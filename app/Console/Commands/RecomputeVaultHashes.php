<?php

namespace App\Console\Commands;

use App\Console\Concerns\VaultHashRules;
use App\Models\GuardianVault;
use App\Models\StudentVault;
use Illuminate\Console\Command;

/**
 * Menghitung ulang *_hash vault siswa & wali ke standar HMAC (HasBlindIndex).
 *
 * Aturan (sudah disepakati):
 * - Idempoten: hanya menulis kolom yang nilainya memang berbeda.
 * - --dry-run: hanya melaporkan apa yang AKAN diubah.
 * - dob: hash dari format Y-m-d. dob_encrypted TIDAK diubah. Yang tak
 *   terparse dilaporkan, tidak ditebak.
 * - agama: hanya selisih huruf besar/kecil & spasi yang diperbaiki
 *   (religion_encrypted ditulis ulang ke nilai enum). Di luar enum dilaporkan.
 * - nilai kosong tetapi hash terisi: hash dikosongkan (hash tanpa nilai tidak bermakna).
 * - NISN yang akan bentrok pada nisn_hash (unik) TIDAK ditulis; semua baris
 *   yang bentrok dilewati dan dilaporkan untuk diputuskan manual.
 * - Gagal dekripsi / gagal simpan: dilewati dan dilaporkan.
 * - Hash staf SIMKA & DataVault tidak disentuh.
 */
class RecomputeVaultHashes extends Command
{
    use VaultHashRules;

    protected $signature = 'vault:recompute-hashes
        {--dry-run : Hanya laporkan, jangan menulis apa pun}
        {--chunk=200 : Jumlah baris per batch}
        {--only= : Batasi ke "students" atau "guardians"}
        {--force : Lewati konfirmasi backup}';

    protected $description = 'Hitung ulang *_hash vault siswa & wali ke HMAC (idempoten, mendukung --dry-run).';

    private bool $dry = false;
    private array $stats = [];
    /** @var array<string, string[]> expected nisn_hash => vault ids */
    private array $nisnGroups = [];
    /** @var array<string, bool> vault id => true bila NISN-nya bentrok */
    private array $nisnConflictIds = [];
    private array $nikGroups = [];

    public function handle(): int
    {
        $this->dry = (bool) $this->option('dry-run');
        $only = $this->option('only');
        $chunk = max(1, (int) $this->option('chunk'));

        if ($only !== null && $only !== '' && ! in_array($only, ['students', 'guardians'], true)) {
            $this->error('--only harus "students" atau "guardians".');

            return self::INVALID;
        }

        if (! $this->dry && ! $this->option('force')
            && ! $this->confirm('Database sudah di-backup dan Anda yakin menulis perubahan?')) {
            $this->warn('Dibatalkan.');

            return self::FAILURE;
        }

        [$fh, $path] = $this->openReport($this->dry ? 'recompute-vault-hashes-dryrun' : 'recompute-vault-hashes');

        $this->info($this->dry ? 'MODE DRY-RUN: tidak ada data yang ditulis.' : 'MODE TULIS.');

        if ($only !== 'guardians') {
            $this->scanStudentDuplicates($chunk);
            $this->processTable(StudentVault::class, 'students_vault', $this->studentFields(), $chunk, $fh, true);
        }

        if ($only !== 'students') {
            $this->processTable(GuardianVault::class, 'guardians_vault', $this->guardianFields(), $chunk, $fh, false);
        }

        $this->reportNikDuplicates($fh);
        fclose($fh);

        $this->printSummary();
        $this->newLine();
        $this->info("Laporan baris yang dilewati/gagal/bentrok: {$path}");

        return self::SUCCESS;
    }

    /** Lewat awal: kelompokkan NISN/NIK berdasarkan hash yang akan ditulis. */
    private function scanStudentDuplicates(int $chunk): void
    {
        StudentVault::query()->chunkById($chunk, function ($rows) {
            foreach ($rows as $row) {
                foreach (['nisn', 'nik'] as $field) {
                    $r = $this->inspectField($row, $field);
                    if (isset($r['expected'])) {
                        $key = $field . 'Groups';
                        $this->{$key}[$r['expected']][] = $row->id;
                    }
                }
            }
        });

        foreach ($this->nisnGroups as $ids) {
            if (count($ids) > 1) {
                foreach ($ids as $id) {
                    $this->nisnConflictIds[$id] = true;
                }
            }
        }
    }

    private function processTable(string $model, string $label, array $fields, int $chunk, $fh, bool $isStudent): void
    {
        $model::query()->chunkById($chunk, function ($rows) use ($label, $fields, $fh, $isStudent) {
            foreach ($rows as $row) {
                $this->bump($label, '_baris', 'diperiksa');
                $changes = [];

                foreach ($fields as $field) {
                    $r = $this->inspectField($row, $field);
                    $status = $r['status'];
                    $hashCol = $field . '_hash';

                    switch ($status) {
                        case 'ok':
                        case 'empty_ok':
                            break;

                        case 'decrypt_fail':
                        case 'dob_unparsable':
                        case 'religion_out_of_enum':
                            // Tidak ditebak: biarkan apa adanya, laporkan.
                            $this->bump($label, $field, 'dilewati_' . $status);
                            fputcsv($fh, [$label, $row->id, $field, $status]);
                            break;

                        case 'orphan_hash':
                            $changes[$hashCol] = null;
                            $this->bump($label, $field, 'hash_dikosongkan');
                            break;

                        default: // missing_hash | legacy_sha256 | other_mismatch
                            if ($isStudent && $field === 'nisn' && isset($this->nisnConflictIds[$row->id])) {
                                $this->bump($label, $field, 'dilewati_bentrok_nisn');
                                fputcsv($fh, [$label, $row->id, 'nisn_hash', 'bentrok_nisn_butuh_keputusan_manual']);
                                break;
                            }
                            $changes[$hashCol] = $r['expected'];
                            $this->bump($label, $field, 'hash_diperbaiki_dari_' . $status);
                    }

                    // Agama: selisih huruf/spasi -> tulis ulang ke nilai enum (keputusan #3).
                    if ($field === 'religion' && isset($r['canon']) && $r['plain'] !== $r['canon']) {
                        $changes['religion_encrypted'] = $r['canon'];
                        $this->bump($label, $field, 'nilai_dirapikan_ke_enum');
                    }
                }

                if ($changes === []) {
                    continue;
                }

                if ($this->dry) {
                    $this->bump($label, '_baris', 'akan_diubah');
                    continue;
                }

                try {
                    $row->timestamps = false; // ini perawatan data, bukan edit pengguna
                    $row->forceFill($changes)->save();
                    $this->bump($label, '_baris', 'diubah');
                } catch (\Throwable $e) {
                    $this->bump($label, '_baris', 'gagal_simpan');
                    fputcsv($fh, [$label, $row->id, implode('|', array_keys($changes)), 'gagal_simpan:' . get_class($e)]);
                }
            }
        });
    }

    private function reportNikDuplicates($fh): void
    {
        foreach ($this->nikGroups as $ids) {
            if (count($ids) > 1) {
                $this->bump('students_vault', 'nik', 'kelompok_duplikat');
                foreach ($ids as $id) {
                    fputcsv($fh, ['students_vault', $id, 'nik_hash', 'duplikat_nik_butuh_keputusan_manual']);
                }
            }
        }

        $nisnGroups = count(array_filter($this->nisnGroups, fn($ids) => count($ids) > 1));
        if ($nisnGroups > 0) {
            $this->bump('students_vault', 'nisn', 'kelompok_duplikat');
            $this->stats['students_vault']['nisn']['kelompok_duplikat'] = $nisnGroups;
        }
    }

    private function bump(string $label, string $field, string $key): void
    {
        $this->stats[$label][$field][$key] = ($this->stats[$label][$field][$key] ?? 0) + 1;
    }

    private function printSummary(): void
    {
        foreach ($this->stats as $label => $fields) {
            $this->newLine();
            $this->info(strtoupper($label));
            $rows = [];
            foreach ($fields as $field => $counts) {
                ksort($counts);
                foreach ($counts as $key => $n) {
                    $rows[] = [$field, $key, $n];
                }
            }
            $this->table(['Kolom', 'Hasil', 'Jumlah'], $rows);
        }

        if ($this->dry) {
            $this->warn('DRY-RUN: angka "akan_diubah" belum ditulis. Jalankan tanpa --dry-run setelah backup.');
        }
    }
}
