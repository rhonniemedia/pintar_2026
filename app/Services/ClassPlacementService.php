<?php

namespace App\Services;

use App\Enums\Student\StudentStatus;
use App\Models\ClassGroup;
use App\Models\ClassGroupStudent;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya aturan penempatan siswa mengambang ke rombel.
 * Semua siswa berhasil, atau tidak ada yang disimpan.
 */
class ClassPlacementService
{
    public function place(array $studentIds, ClassGroup $target, bool $confirmRetention = false): int
    {
        return DB::transaction(function () use ($studentIds, $target, $confirmRetention) {
            $studentIds = array_unique($studentIds);
            $semester = $target->semester;

            // Kunci baris siswa agar dua admin tidak menempatkan siswa yang sama bersamaan.
            $students = Student::whereIn('id', $studentIds)->lockForUpdate()->get();

            if ($students->count() !== count($studentIds)) {
                $this->fail('Sebagian siswa tidak ditemukan.');
            }

            $today = today();
            $date = $today->between($semester->start_date, $semester->end_date)
                ? $today->toDateString()
                : $semester->start_date;

            foreach ($students as $student) {
                $name = $student->name;

                if ($student->status !== StudentStatus::ACTIVE) {
                    $this->fail("{$name} tidak berstatus aktif.");
                }

                if ($student->entry_date?->gt($semester->end_date)) {
                    $this->fail("{$name} belum terdaftar pada periode semester ini.");
                }

                if ($student->concentration_id !== $target->concentration_id) {
                    $this->fail("Jurusan {$name} tidak sesuai dengan rombel tujuan.");
                }

                if ($student->activeClassGroup()->where('semester_id', $semester->id)->exists()) {
                    $this->fail("{$name} sudah memiliki rombel di semester ini.");
                }

                $last = $this->lastPlacement($student->id, $semester->start_date);

                if ($last) {
                    $from = (int) $last->classGroup->grade_level;
                    $to = (int) $target->grade_level;
                    $sameYear = $last->classGroup->semester->academic_year_id === $semester->academic_year_id;

                    if ($sameYear ? $to !== $from : ! in_array($to, [$from, $from + 1], true)) {
                        $this->fail("{$name} terakhir di tingkat {$from}, tidak bisa ditempatkan di tingkat {$to}.");
                    }

                    if (! $sameYear && $to === $from && ! $confirmRetention) {
                        $this->fail("{$name} akan tinggal kelas. Konfirmasi lewat halaman Siswa Mengambang.");
                    }

                    if (! $last->exit_date) {
                        $last->update(['exit_date' => $date]);
                    }
                }

                // Pakai ulang baris lama di rombel yang sama (ada unique key).
                $row = ClassGroupStudent::firstOrNew([
                    'student_id' => $student->id,
                    'class_group_id' => $target->id,
                ]);

                $row->forceFill([
                    'entry_date' => $date,
                    'exit_date' => null,
                    'exit_reason' => null,
                    'mutation_id' => null,
                ])->save();
            }

            return $students->count();
        });
    }

    /** Penempatan terakhir sebelum tanggal mulai semester tujuan. */
    private function lastPlacement(string $studentId, string $before): ?ClassGroupStudent
    {
        return ClassGroupStudent::with('classGroup.semester')
            ->where('student_id', $studentId)
            ->whereNull('exit_reason')
            ->whereHas('classGroup.semester', fn($q) => $q->where('start_date', '<', $before))
            ->get()
            ->sortByDesc(fn($row) => $row->classGroup->semester->start_date)
            ->first();
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['student_ids' => $message]);
    }
}
