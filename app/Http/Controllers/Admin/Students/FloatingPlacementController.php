<?php

namespace App\Http\Controllers\Admin\Students;

use App\Enums\Student\StudentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Services\AcademicPeriod;
use App\Services\ClassPlacementService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FloatingPlacementController extends Controller
{
    public function __construct(private readonly AcademicPeriod $academicPeriod) {}

    public function form(Request $request)
    {
        $semester = $this->academicPeriod->current();

        $students = Student::with('classGroups.semester')
            ->whereIn('id', (array) $request->query('student_ids', []))
            ->where('status', StudentStatus::ACTIVE->value)
            ->orderBy('name')
            ->get();

        $concentrationIds = $students->pluck('concentration_id')->unique();

        $classGroups = $semester && $concentrationIds->count() === 1
            ? ClassGroup::where('semester_id', $semester->id)
            ->where('concentration_id', $concentrationIds->first())
            ->orderBy('grade_level')
            ->orderBy('group_number')
            ->get()
            : collect();

        return view('pages.admin.students.floating.partials._place-modal', [
            'students' => $students,
            'classGroups' => $classGroups,
            'semester' => $semester,
            'mixed' => $concentrationIds->count() > 1,
        ]);
    }

    public function store(Request $request, ClassPlacementService $placement)
    {
        try {
            $data = $request->validate([
                'class_group_id' => 'required|uuid|exists:acd_class_groups,id',
                'student_ids' => 'required|array|min:1',
                'student_ids.*' => 'uuid',
            ], [
                'class_group_id.required' => 'Pilih rombel tujuan.',
                'student_ids.required' => 'Pilih minimal satu siswa.',
            ]);

            $target = ClassGroup::findOrFail($data['class_group_id']);

            if ($target->semester_id !== $this->academicPeriod->currentId()) {
                throw ValidationException::withMessages([
                    'class_group_id' => 'Rombel tujuan bukan dari semester yang sedang dilihat.',
                ]);
            }

            $count = $placement->place($data['student_ids'], $target, $request->boolean('konfirmasi_tinggal'));
        } catch (ValidationException $e) {
            return response()->noContent(422)->header('HX-Trigger', json_encode([
                'showAlert' => ['icon' => 'error', 'title' => 'Gagal!', 'text' => $e->validator->errors()->first()],
            ]));
        }

        return response()->noContent()->header('HX-Trigger', json_encode([
            'showAlert' => ['icon' => 'success', 'title' => 'Berhasil!', 'text' => "{$count} siswa ditempatkan."],
            'refreshStudentData' => true,
            'placement-done' => true,
        ]));
    }
}
