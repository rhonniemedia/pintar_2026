<?php

namespace App\Console\Commands;

use App\Console\Concerns\VaultHashRules;
use App\Models\GuardianVault;
use App\Models\StudentVault;
use Illuminate\Console\Command;

/**
 * AUDIT BACA-SAJA. Tidak menulis apa pun ke database.
 *
 * Menilai tiap kolom *_hash terhadap standar: HMAC dari nilai hasil dekripsi
 * (dob = Y-m-d, agama = nilai enum). Detail per baris ditulis ke CSV di
 * storage/app tanpa memuat nilai asli (hanya id, kolom, kode masalah).
 */
class AuditVaultHashes extends Command
{
    use VaultHashRules;

    protected $signature = 'vault:audit-hashes {--chunk=200 : Jumlah baris per batch}';

    protected $description = 'Audit (baca-saja) konsistensi *_hash vault siswa & wali terhadap standar HMAC.';

    private array $stats = [];
    private array $religionValues = [];
    private array $dobFormats = [];
    private array $seen = [];
    private int $rows = 0;

    public function handle(): int
    {
        [$fh, $path] = $this->openReport('audit-vault-hashes');
        $chunk = max(1, (int) $this->option('chunk'));

        $this->info('Audit dimulai (tidak ada data yang diubah)...');

        $this->auditTable(StudentVault::class, 'students_vault', $this->studentFields(), $chunk, $fh);
        $this->auditTable(GuardianVault::class, 'guardians_vault', $this->guardianFields(), $chunk, $fh);

        $dupes = $this->reportDuplicates($fh);

        fclose($fh);

        $this->printSummary();

        $this->newLine();
        $this->line('Calon bentrok setelah hash dihitung ulang (nilai asli sama):');
        foreach ($dupes as $label => $count) {
            $this->line("  - {$label}: {$count} kelompok");
        }

        $this->newLine();
        $this->info("Laporan detail per baris: {$path}");

        return self::SUCCESS;
    }

    private function auditTable(string $model, string $label, array $fields, int $chunk, $fh): void
    {
        $model::query()->chunkById($chunk, function ($rows) use ($label, $fields, $fh) {
            foreach ($rows as $row) {
                $this->rows++;
                $this->stats[$label]['_baris'] = ($this->stats[$label]['_baris'] ?? 0) + 1;

                foreach ($fields as $field) {
                    $r = $this->inspectField($row, $field);
                    $status = $r['status'];

                    $this->bump($label, $field, $status);

                    if (! in_array($status, ['ok', 'empty_ok'], true)) {
                        fputcsv($fh, [$label, $row->id, $field . '_hash', $status]);
                    }

                    if ($label === 'students_vault') {
                        $this->collectStudentExtras($row, $field, $r, $fh);
                    }
                }
            }
        });
    }

    private function collectStudentExtras($row, string $field, array $r, $fh): void
    {
        $plain = $r['plain'] ?? null;

        if ($field === 'religion') {
            if ($plain === null || $plain === '') {
                $this->bump('students_vault', 'religion', 'kosong');
            } else {
                $this->religionValues[$plain] = ($this->religionValues[$plain] ?? 0) + 1;

                if (isset($r['canon']) && $plain !== $r['canon']) {
                    $this->bump('students_vault', 'religion', 'beda_huruf_atau_spasi');
                    fputcsv($fh, ['students_vault', $row->id, 'religion_encrypted', 'beda_huruf_atau_spasi']);
                }
            }
        }

        if ($field === 'dob' && $plain !== null && $plain !== '') {
            $fmt = match (true) {
                (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $plain) => 'Y-m-d',
                (bool) preg_match('/^\d{4}-\d{2}-\d{2}[ T]/', $plain) => 'Y-m-d + jam',
                default => 'lainnya',
            };
            $this->dobFormats[$fmt] = ($this->dobFormats[$fmt] ?? 0) + 1;
        }

        if (in_array($field, ['nisn', 'nik'], true) && isset($r['expected'])) {
            $this->seen[$field][$r['expected']][] = $row->id;
        }
    }

    private function reportDuplicates($fh): array
    {
        $out = [];

        foreach (['nisn', 'nik'] as $field) {
            $groups = array_filter($this->seen[$field] ?? [], fn($ids) => count($ids) > 1);
            $out[strtoupper($field)] = count($groups);

            foreach ($groups as $ids) {
                foreach ($ids as $id) {
                    fputcsv($fh, ['students_vault', $id, $field . '_hash', 'duplikat_setelah_hitung_ulang']);
                }
            }
        }

        return $out;
    }

    private function bump(string $label, string $field, string $key): void
    {
        $this->stats[$label][$field][$key] = ($this->stats[$label][$field][$key] ?? 0) + 1;
    }

    private function printSummary(): void
    {
        foreach ($this->stats as $label => $fields) {
            $this->newLine();
            $this->info(strtoupper($label) . ' (' . ($fields['_baris'] ?? 0) . ' baris)');
            unset($fields['_baris']);

            $rows = [];
            foreach ($fields as $field => $counts) {
                ksort($counts);
                foreach ($counts as $status => $n) {
                    $rows[] = [$field, $status, $n];
                }
            }
            $this->table(['Kolom', 'Status', 'Jumlah'], $rows);
        }

        $this->newLine();
        $this->info('Nilai agama unik (hasil dekripsi, apa adanya):');
        arsort($this->religionValues);
        $this->table(
            ['Nilai', 'Jumlah'],
            array_map(fn($v, $n) => ['"' . $v . '"', $n], array_keys($this->religionValues), $this->religionValues)
        );

        $this->info('Format dob_encrypted:');
        $this->table(
            ['Format', 'Jumlah'],
            array_map(fn($f, $n) => [$f, $n], array_keys($this->dobFormats), $this->dobFormats)
        );

        $this->line('Keterangan status: ok = sudah HMAC benar; legacy_sha256 = masih SHA-256 lama;');
        $this->line('missing_hash = nilai ada tapi hash kosong; orphan_hash = hash ada tapi nilai kosong;');
        $this->line('other_mismatch = tidak cocok HMAC maupun SHA-256 (hash basi / tidak sinkron);');
        $this->line('decrypt_fail = gagal didekripsi; dob_unparsable / religion_out_of_enum = tidak ditebak.');
    }
}
