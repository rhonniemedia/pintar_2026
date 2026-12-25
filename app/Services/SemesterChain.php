<?php

namespace App\Services;

use App\Models\CoreAcademicYear;
use App\Models\CoreSemester;

/**
 * Menghitung ulang next_id seluruh semester:
 * ganjil -> genap (tahun ajaran sama) -> ganjil (tahun ajaran berikutnya).
 * Jika semester berikutnya belum ada, next_id dikosongkan (tidak dilompati).
 */
class SemesterChain
{
    public function sync(): void
    {
        $years = CoreAcademicYear::orderBy('start_date')->pluck('id')->values();

        // Jika ada data ganda, pilih yang aktif, lalu yang paling baru dibuat.
        $map = CoreSemester::orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn($s) => $s->academic_year_id . '|' . $s->type)
            ->map->first();

        $nextIds = [];

        foreach ($years as $i => $yearId) {
            $odd = $map->get($yearId . '|odd');
            $even = $map->get($yearId . '|even');
            $nextYear = $years->get($i + 1);

            if ($odd) {
                $nextIds[$odd->id] = $even?->id;
            }

            if ($even) {
                $nextIds[$even->id] = $nextYear ? $map->get($nextYear . '|odd')?->id : null;
            }
        }

        foreach (CoreSemester::all() as $semester) {
            $semester->update(['next_id' => $nextIds[$semester->id] ?? null]);
        }
    }
}
