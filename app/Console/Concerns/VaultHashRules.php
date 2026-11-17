<?php

namespace App\Console\Concerns;

use App\Traits\HasBlindIndex;
use Illuminate\Database\Eloquent\Model;

/**
 * Aturan bersama untuk command audit & hitung ulang hash vault.
 * Satu sumber kebenaran supaya audit dan perbaikan tidak berbeda penilaian.
 */
trait VaultHashRules
{
    use HasBlindIndex;

    protected function studentFields(): array
    {
        return ['nisn', 'nik', 'dob', 'religion', 'email', 'phone_number', 'district'];
    }

    protected function guardianFields(): array
    {
        return ['nik', 'phone_number'];
    }

    /**
     * @return array{0: ?string, 1: ?string} [nilai kanonik, kode masalah]
     */
    protected function canonicalValue(string $field, string $plain): array
    {
        if ($field === 'dob') {
            $n = $this->normalizeDob($plain);

            return $n !== null ? [$n, null] : [null, 'dob_unparsable'];
        }

        if ($field === 'religion') {
            $c = $this->canonicalReligion($plain);

            return $c !== null ? [$c, null] : [null, 'religion_out_of_enum'];
        }

        return [$plain, null];
    }

    /**
     * Periksa satu kolom hash pada satu baris vault.
     *
     * status: decrypt_fail | empty_ok | orphan_hash | dob_unparsable |
     *         religion_out_of_enum | ok | missing_hash | legacy_sha256 |
     *         other_mismatch
     */
    protected function inspectField(Model $row, string $field): array
    {
        $stored = $row->{$field . '_hash'};

        try {
            $plain = $row->{$field . '_encrypted'};
        } catch (\Throwable) {
            return ['status' => 'decrypt_fail'];
        }

        $plain = $plain === null ? '' : trim((string) $plain);

        if ($plain === '') {
            return [
                'status' => $stored === null ? 'empty_ok' : 'orphan_hash',
                'plain'  => '',
                'stored' => $stored,
            ];
        }

        [$canon, $problem] = $this->canonicalValue($field, $plain);

        if ($problem !== null) {
            return ['status' => $problem, 'plain' => $plain, 'stored' => $stored];
        }

        $expected = $this->blindIndexHash($canon);

        $status = match (true) {
            $stored === $expected => 'ok',
            $stored === null => 'missing_hash',
            in_array($stored, $this->legacyHashes($plain, $canon), true) => 'legacy_sha256',
            default => 'other_mismatch',
        };

        return compact('status', 'plain', 'canon', 'expected', 'stored');
    }

    /** Varian SHA-256 tanpa kunci yang dulu dipakai SpmbSyncController. */
    private function legacyHashes(string $plain, string $canon): array
    {
        return array_values(array_unique([
            hash('sha256', $plain),
            hash('sha256', strtolower($plain)),
            hash('sha256', $canon),
            hash('sha256', strtolower($canon)),
        ]));
    }

    /** Buka file CSV laporan di storage/app. Mengembalikan [handle, path]. */
    protected function openReport(string $prefix): array
    {
        $path = storage_path('app/' . $prefix . '-' . date('Ymd-His') . '.csv');
        $fh = fopen($path, 'w');
        fputcsv($fh, ['tabel', 'id', 'kolom', 'masalah']);

        return [$fh, $path];
    }
}
