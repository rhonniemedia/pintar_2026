<?php

namespace App\Http\Controllers\Admin\Master;

use App\Enums\Student\StudentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\CoreAcademicYear;
use App\Models\CoreConcentration;
use App\Models\CoreSemester;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use App\Services\SemesterChain;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    /* ============================================================
     * INDEX (Tab-based listing dengan HTMX)
     * ========================================================== */

    public function index(Request $request): View|string
    {
        $activeTab = $request->query('tab', 'academic-year');
        $search    = $request->query('search', '');

        [$data, $viewPartial] = match ($activeTab) {
            'academic-year' => [
                CoreAcademicYear::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orderBy('start_date', 'desc')
                    ->paginate(10),
                'pages.admin.master.partials._table-academic-year',
            ],
            'semester' => [
                CoreSemester::with('academicYear')
                    ->when($search, fn($q) => $q->where('code', 'like', "%{$search}%"))
                    ->orderBy('start_date', 'desc')
                    ->paginate(10),
                'pages.admin.master.partials._table-semester',
            ],
            'concentration' => [
                CoreConcentration::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orderBy('name', 'asc')
                    ->paginate(10),
                'pages.admin.master.partials._table-concentration',
            ],
            default => abort(404),
        };

        if ($request->header('HX-Request')) {
            return view($viewPartial, compact('data'))->render();
        }

        return view('pages.admin.master.index', compact('activeTab', 'data', 'search', 'viewPartial'));
    }

    /* ============================================================
     * ACADEMIC YEAR
     * ========================================================== */

    public function createAcademicYear(): View
    {
        return view('pages.admin.master.partials._modal-academic-year');
    }

    public function storeAcademicYear(Request $request): View|Response
    {
        $validator = $this->academicYearValidator($request);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-academic-year',
                $validator
            );
        }

        DB::transaction(function () use ($request) {
            // Cari tahun ajaran yang sedang aktif saat ini
            $activeYear = CoreAcademicYear::where('status', 'active')->first();

            // Buat data tahun ajaran baru
            $newYear = CoreAcademicYear::create([
                'name'       => $request->name,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'status'     => $request->status ?? 'inactive',
            ]);

            // Isi next_id pada tahun ajaran yang aktif sebelumnya dengan ID yang baru dibuat
            if ($activeYear) {
                $activeYear->update(['next_id' => $newYear->id]);
            }

            // Jika user langsung membuat tahun ajaran ini sebagai 'Aktif', nonaktifkan yang lain
            if ($request->status === 'active') {
                CoreAcademicYear::where('id', '!=', $newYear->id)
                    ->update(['status' => 'inactive']);
            }
        });

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Tahun ajaran baru berhasil ditambahkan.',
            refreshTable: true,
            closeModal: true
        );
    }

    /**
     * Tampilkan form edit (modal) Tahun Ajaran. Menggunakan view yang sama dengan create.
     */
    public function editAcademicYear(string $id): View
    {
        $academicYear = CoreAcademicYear::findOrFail($id);

        return view('pages.admin.master.partials._modal-academic-year', compact('academicYear'));
    }

    /**
     * Update data Tahun Ajaran.
     */
    public function updateAcademicYear(Request $request, string $id): View|Response
    {
        $academicYear = CoreAcademicYear::findOrFail($id);

        $validator = $this->academicYearValidator($request, $academicYear->id);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-academic-year',
                $validator,
                ['academicYear' => $academicYear]
            );
        }

        DB::transaction(function () use ($request, $academicYear) {
            // Update data tahun ajaran
            $academicYear->update([
                'name'       => $request->name,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'status'     => $request->status ?? 'inactive',
            ]);

            // Jika status diubah menjadi 'Aktif', pastikan tahun ajaran lain dinonaktifkan
            if ($request->status === 'active') {
                CoreAcademicYear::where('id', '!=', $academicYear->id)
                    ->update(['status' => 'inactive']);
            }
        });

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data tahun ajaran berhasil diperbarui.',
            refreshTable: true,
            closeModal: true
        );
    }

    /**
     * Hapus data Tahun Ajaran.
     */
    public function destroyAcademicYear(string $id): Response
    {
        $academicYear = CoreAcademicYear::find($id);

        if (! $academicYear) {
            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Gagal!',
                text: 'Data tahun ajaran tidak ditemukan atau sudah dihapus sebelumnya.'
            );
        }

        // Foreign key bersifat cascade, jadi isinya harus dicek sebelum menghapus.
        if ($this->adaDataTerkait(['academic_year_id'], [$academicYear->id])) {
            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Tidak Bisa Dihapus',
                text: 'Tahun ajaran ini sudah berisi semester atau data lain. Hapus isinya terlebih dahulu.'
            );
        }

        try {
            $academicYear->delete();
        } catch (QueryException $e) {
            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Tidak Bisa Dihapus',
                text: 'Tahun ajaran ini masih terhubung dengan data lain (semester/rombel). Hapus data terkait terlebih dahulu.'
            );
        }

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data tahun ajaran berhasil dihapus.',
            refreshTable: true
        );
    }

    /**
     * Aturan & pesan validasi untuk form Tahun Ajaran (dipakai store & update).
     */
    private function academicYearValidator(Request $request, ?string $ignoreId = null)
    {
        return Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('core_academic_years', 'name')->ignore($ignoreId),
            ],
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'status'     => 'nullable|in:active,inactive',
        ], [
            'name.required'       => 'Nama tahun ajaran wajib diisi.',
            'name.max'             => 'Nama tahun ajaran maksimal 50 karakter.',
            'name.unique'          => 'Nama tahun ajaran sudah terdaftar, gunakan nama lain.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date'     => 'Format tanggal mulai tidak valid.',
            'end_date.required'   => 'Tanggal selesai wajib diisi.',
            'end_date.date'       => 'Format tanggal selesai tidak valid.',
            'end_date.after'      => 'Tanggal selesai harus setelah tanggal mulai.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);
    }

    /* ============================================================
     * SEMESTER
     * ========================================================== */

    public function createSemester(): View
    {
        return view('pages.admin.master.partials._modal-semester', [
            'academicYears' => $this->getAcademicYearsOptions(),
            'semesters'     => $this->getSemestersOptions(),
        ]);
    }

    public function storeSemester(Request $request): View|Response
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id'   => 'required|exists:core_academic_years,id',
            'type'               => ['required', 'in:odd,even', Rule::unique('core_semesters', 'type')
                ->where('academic_year_id', $request->input('academic_year_id'))],
            'code'               => 'required|string|max:20|unique:core_semesters,code',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date|after:start_date',
            'status'             => 'nullable|in:active,inactive', // Tambahan validasi status
            'duplikat_rombel'    => 'nullable|boolean',
            // Semester genap: sumber harus semester ganjil di tahun ajaran yang sama.
            // Semester ganjil: sumber harus semester genap (awal kenaikan kelas).
            'sumber_semester_id' => [
                'exclude_unless:duplikat_rombel,1',
                'required',
                'uuid',
                Rule::exists('core_semesters', 'id')->where(function ($query) use ($request) {
                    if ($request->input('type') === 'even') {
                        $query->where('type', 'odd')
                            ->where('academic_year_id', $request->input('academic_year_id'));
                    } else {
                        $query->where('type', 'even');
                    }
                }),
            ],
        ], [
            'type.unique'                 => 'Semester tipe ini sudah ada pada tahun ajaran tersebut.',
            'sumber_semester_id.required' => 'Pilih semester sumber untuk duplikasi rombel.',
            'sumber_semester_id.exists'   => 'Semester sumber tidak sesuai. Semester genap menyalin dari semester ganjil di tahun ajaran yang sama, semester ganjil menyalin dari semester genap.',
        ]);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-semester',
                $validator,
                [
                    'academicYears' => $this->getAcademicYearsOptions(),
                    'semesters'     => $this->getSemestersOptions(),
                ]
            );
        }

        $pesan = 'Semester baru berhasil ditambahkan.';

        DB::transaction(function () use ($request, &$pesan) {
            $newSemester = CoreSemester::create([
                'academic_year_id' => $request->academic_year_id,
                'type'             => $request->type,
                'code'             => $request->code,
                'start_date'       => $request->start_date,
                'end_date'         => $request->end_date,
                'status'           => $request->status ?? 'inactive',
            ]);

            // Susun ulang rantai next_id (dipakai menu kenaikan kelas)
            app(SemesterChain::class)->sync();

            // Nonaktifkan semester lain jika yang baru ini diset Aktif
            if ($request->status === 'active') {
                CoreSemester::where('id', '!=', $newSemester->id)
                    ->update(['status' => 'inactive']);
            }

            // Duplikasi rombel jika diminta:
            // - genap  : rombel + siswa aktif disalin, tingkat kelas tetap
            // - ganjil : hanya rombel yang disalin, tingkat kelas naik
            if ($request->boolean('duplikat_rombel')) {
                if ($newSemester->isEven()) {
                    [$jumlahRombel, $jumlahSiswa] = $this->salinRombelBesertaSiswa($request->sumber_semester_id, $newSemester);
                    $pesan = "Semester genap dibuat. {$jumlahRombel} rombel dan {$jumlahSiswa} siswa aktif disalin.";
                } else {
                    $this->duplikatRombelDenganKenaikanKelas($request->sumber_semester_id, $newSemester->id);
                    $pesan = 'Semester ganjil dibuat. Rombel disalin tanpa siswa.';
                }
            }
        });

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: $pesan,
            refreshTable: true,
            closeModal: true
        );
    }

    /**
     * Semester genap: salin rombel apa adanya (tingkat, nama, wali kelas)
     * beserta siswa yang masih aktif. Baris penempatan lama tidak diubah.
     *
     * @return array{0: int, 1: int} jumlah rombel dan siswa yang disalin
     */
    private function salinRombelBesertaSiswa(string $sumberSemesterId, CoreSemester $semesterBaru): array
    {
        $jumlahRombel = 0;
        $jumlahSiswa  = 0;

        foreach (ClassGroup::where('semester_id', $sumberSemesterId)->get() as $rombel) {
            $rombelBaru = ClassGroup::create([
                'semester_id'         => $semesterBaru->id,
                'concentration_id'    => $rombel->concentration_id,
                'homeroom_teacher_id' => $rombel->homeroom_teacher_id,
                'grade_level'         => $rombel->grade_level,
                'name'                => $rombel->name,
                'group_number'        => $rombel->group_number,
            ]);
            $jumlahRombel++;

            // activeStudents() masih menyertakan siswa lulus, jadi disaring lagi.
            $siswaIds = $rombel->activeStudents()
                ->where('acd_students.status', StudentStatus::ACTIVE->value)
                ->pluck('acd_students.id');

            // Insert langsung karena tabel pivot memakai primary key UUID,
            // yang tidak diisi otomatis oleh attach().
            $baris = $siswaIds->map(fn($studentId) => [
                'id'             => (string) Str::uuid(),
                'student_id'     => $studentId,
                'class_group_id' => $rombelBaru->id,
                'entry_date'     => $semesterBaru->start_date,
                'created_at'     => now(),
                'updated_at'     => now(),
            ])->all();

            if ($baris) {
                DB::table('acd_class_group_students')->insert($baris);
                $jumlahSiswa += count($baris);
            }
        }

        return [$jumlahRombel, $jumlahSiswa];
    }

    /**
     * Semester ganjil: salin rombel (tanpa siswa) dari semester sumber ke semester baru,
     * sekaligus menerapkan kenaikan tingkat kelas (10 -> 11 -> 12).
     *
     * Catatan skema: `grade_level` pada acd_class_groups adalah string angka ('10','11','12'),
     * bukan relasi ke tabel Kelas terpisah. Namun field `name` (contoh: 'X RPL 1') masih
     * memakai penomoran romawi, sehingga penggantian nama rombel tetap memakai romawi.
     */
    private function duplikatRombelDenganKenaikanKelas(string $sumberSemesterId, string $semesterBaruId): void
    {
        // Mapping kenaikan tingkat (grade_level). Tingkat 12 tidak naik (lulus).
        $kenaikanGrade = [
            '10' => '11',
            '11' => '12',
        ];

        // Mapping grade_level -> romawi, dipakai untuk mengganti penomoran pada nama rombel.
        $romawiGrade = [
            '10' => 'X',
            '11' => 'XI',
            '12' => 'XII',
        ];

        $rombelsLama = ClassGroup::where('semester_id', $sumberSemesterId)->get();

        foreach ($rombelsLama as $rombel) {
            $gradeLama = $rombel->grade_level;
            $gradeBaru = $kenaikanGrade[$gradeLama] ?? null;

            // Jika ada tingkat berikutnya (bukan lulusan dari grade 12), buat rombel baru
            if ($gradeBaru) {
                $namaBaru = $rombel->name
                    ? Str::replaceFirst($romawiGrade[$gradeLama], $romawiGrade[$gradeBaru], $rombel->name)
                    : null;

                ClassGroup::create([
                    'semester_id'         => $semesterBaruId,
                    'concentration_id'    => $rombel->concentration_id,
                    // Wali kelas diikutsertakan (naik bersama kelasnya)
                    'homeroom_teacher_id' => $rombel->homeroom_teacher_id,
                    'grade_level'         => $gradeBaru,
                    'name'                => $namaBaru,
                    'group_number'        => $rombel->group_number,
                ]);
            }

            // Untuk rombel tingkat 10, buat ulang rombel tingkat 10 yang sama di semester baru
            // (menampung siswa baru / siswa yang tinggal kelas).
            if ($gradeLama === '10') {
                ClassGroup::firstOrCreate(
                    [
                        'semester_id'      => $semesterBaruId,
                        'concentration_id' => $rombel->concentration_id,
                        'grade_level'      => '10',
                        'group_number'     => $rombel->group_number,
                    ],
                    [
                        // Wali kelas dikosongkan untuk menghindari bentrok/duplikat 
                        // dengan kelas 11 yang baru saja membawa wali kelas ini
                        'homeroom_teacher_id' => null,
                        'name'                => $rombel->name,
                    ]
                );
            }
        }
    }

    /**
     * Tampilkan form edit (modal) Semester.
     */
    public function editSemester(string $id): View
    {
        $semester = CoreSemester::findOrFail($id);

        return view('pages.admin.master.partials._modal-semester', [
            'semester'      => $semester,
            'academicYears' => $this->getAcademicYearsOptions(),
        ]);
    }

    /**
     * Update data Semester.
     */
    public function updateSemester(Request $request, string $id): View|Response
    {
        $semester = CoreSemester::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'academic_year_id' => 'required|exists:core_academic_years,id',
            'type'             => ['required', 'in:odd,even', Rule::unique('core_semesters', 'type')
                ->where('academic_year_id', $request->input('academic_year_id'))
                ->ignore($semester->id)],
            'code'             => 'required|string|max:20|unique:core_semesters,code,' . $semester->id,
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'status'           => 'nullable|in:active,inactive', // Tambahan validasi status
        ], [
            'type.unique' => 'Semester tipe ini sudah ada pada tahun ajaran tersebut.',
        ]);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-semester',
                $validator,
                [
                    'semester'      => $semester,
                    'academicYears' => $this->getAcademicYearsOptions(),
                ]
            );
        }

        DB::transaction(function () use ($request, $semester) {
            $semester->update([
                'academic_year_id' => $request->academic_year_id,
                'type'             => $request->type,
                'code'             => $request->code,
                'start_date'       => $request->start_date,
                'end_date'         => $request->end_date,
                'status'           => $request->status ?? 'inactive',
            ]);

            // Nonaktifkan semester lain jika status diubah menjadi Aktif
            if ($request->status === 'active') {
                CoreSemester::where('id', '!=', $semester->id)
                    ->update(['status' => 'inactive']);
            }

            app(SemesterChain::class)->sync();
        });

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data semester berhasil diperbarui.',
            refreshTable: true,
            closeModal: true
        );
    }

    /**
     * Hapus data Semester beserta rombelnya, hanya jika semua rombel kosong.
     */
    public function destroySemester(string $id): Response
    {
        try {
            return DB::transaction(function () use ($id) {
                $semester = CoreSemester::lockForUpdate()->find($id);

                if (! $semester) {
                    return $this->htmxAlertResponse(
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Data semester tidak ditemukan atau sudah dihapus sebelumnya.'
                    );
                }

                if ($semester->status === 'active') {
                    return $this->htmxAlertResponse(
                        icon: 'error',
                        title: 'Tidak Bisa Dihapus',
                        text: 'Semester aktif tidak boleh dihapus.'
                    );
                }

                $rombelIds = ClassGroup::where('semester_id', $semester->id)
                    ->lockForUpdate()
                    ->pluck('id');

                // Baris penempatan apa pun (termasuk riwayat pindah kelas) memblokir
                // penghapusan, karena foreign key akan ikut menghapusnya (cascade).
                $adaSiswa = DB::table('acd_class_group_students')
                    ->whereIn('class_group_id', $rombelIds)
                    ->exists();

                if ($adaSiswa) {
                    return $this->htmxAlertResponse(
                        icon: 'error',
                        title: 'Tidak Bisa Dihapus',
                        text: 'Masih ada siswa di dalam rombel semester ini.'
                    );
                }

                ClassGroup::whereIn('id', $rombelIds)->delete();
                $semester->delete();
                app(SemesterChain::class)->sync();

                return $this->htmxAlertResponse(
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "Semester dan {$rombelIds->count()} rombel berhasil dihapus.",
                    refreshTable: true
                );
            });
        } catch (QueryException $e) {
            report($e);

            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Tidak Bisa Dihapus',
                text: 'Semester atau rombelnya masih terhubung dengan data lain. Tidak ada data yang dihapus.'
            );
        }
    }

    /**
     * Cek semua tabel: adakah kolom berakhiran tertentu yang menunjuk ke ID ini?
     */
    private function adaDataTerkait(array $akhiranKolom, array $ids, array $abaikan = []): bool
    {
        return collect(Schema::getTables())
            ->pluck('name')
            ->unique()
            ->diff($abaikan)
            ->contains(function (string $tabel) use ($akhiranKolom, $ids) {
                foreach (Schema::getColumnListing($tabel) as $kolom) {
                    if (Str::endsWith($kolom, $akhiranKolom) && DB::table($tabel)->whereIn($kolom, $ids)->exists()) {
                        return true;
                    }
                }

                return false;
            });
    }

    /* ============================================================
     * CONCENTRATION (JURUSAN)
     * ========================================================== */

    public function createConcentration(): View
    {
        return view('pages.admin.master.partials._modal-concentration');
    }

    public function storeConcentration(Request $request): View|Response
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'alias'       => 'required|string|max:50|unique:core_concentrations,alias',
            'code'        => 'required|string|max:50|unique:core_concentrations,code',
            'icon'        => 'required|string|max:50',
            'description' => 'required|string|max:500',
            'status'      => 'nullable|in:active,archived', // Tambahan Validasi Status
        ]);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-concentration',
                $validator
            );
        }

        CoreConcentration::create([
            'name'        => $request->name,
            'alias'       => $request->alias,
            'code'        => $request->code,
            'icon'        => $request->icon,
            'description' => $request->description,
            'status'      => $request->status ?? 'active',
        ]);

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Jurusan baru berhasil ditambahkan.',
            refreshTable: true,
            closeModal: true
        );
    }

    public function editConcentration(string $id): View
    {
        $concentration = CoreConcentration::findOrFail($id);

        return view('pages.admin.master.partials._modal-concentration', compact('concentration'));
    }

    public function updateConcentration(Request $request, string $id): View|Response
    {
        $concentration = CoreConcentration::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'alias'       => 'required|string|max:50|unique:core_concentrations,alias,' . $concentration->id,
            'code'        => 'required|string|max:50|unique:core_concentrations,code,' . $concentration->id,
            'icon'        => 'required|string|max:50',
            'description' => 'required|string|max:500',
            'status'      => 'nullable|in:active,archived',
        ]);

        if ($validator->fails()) {
            return $this->renderModalWithErrors(
                'pages.admin.master.partials._modal-concentration',
                $validator,
                ['concentration' => $concentration]
            );
        }

        $concentration->update([
            'name'        => $request->name,
            'alias'       => $request->alias,
            'code'        => $request->code,
            'icon'        => $request->icon,
            'description' => $request->description,
            'status'      => $request->status ?? 'active',
        ]);

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data jurusan berhasil diperbarui.',
            refreshTable: true,
            closeModal: true
        );
    }

    public function destroyConcentration(string $id): Response
    {
        $concentration = CoreConcentration::find($id);

        if (! $concentration) {
            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Gagal!',
                text: 'Data jurusan tidak ditemukan.'
            );
        }

        try {
            $concentration->delete();
        } catch (QueryException $e) {
            return $this->htmxAlertResponse(
                icon: 'error',
                title: 'Tidak Bisa Dihapus',
                text: 'Jurusan ini masih terhubung dengan data siswa atau rombel.'
            );
        }

        return $this->htmxAlertResponse(
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data jurusan berhasil dihapus.',
            refreshTable: true
        );
    }

    /* ============================================================
     * PRIVATE HELPERS
     * ========================================================== */

    /**
     * Render modal form beserta error validasi & old input (HTMX-friendly).
     */
    private function renderModalWithErrors(string $view, $validator, array $data = []): View
    {
        // old() membaca dari session; now() membuatnya hanya berlaku di request ini.
        session()->now('_old_input', request()->except('_token', '_method'));

        // @error butuh ViewErrorBag. Dibagikan lewat share() agar komponen
        // seperti x-ui.select juga bisa membacanya.
        view()->share('errors', (new ViewErrorBag())->put('default', $validator->errors()));

        return view($view, $data);
    }

    /**
     * Response HTMX generik yang men-trigger SweetAlert (via event 'showAlert'),
     * opsional refresh tabel & tutup modal.
     *
     * @param  string  $icon   'success' | 'error' | 'warning' | 'info'
     */
    private function htmxAlertResponse(
        string $icon,
        string $title,
        string $text = '',
        bool $refreshTable = false,
        bool $closeModal = false
    ): Response {
        $trigger = [
            'showAlert' => [
                'icon'  => $icon,
                'title' => $title,
                'text'  => $text,
            ],
        ];

        if ($refreshTable) {
            $trigger['refreshTable'] = true;
        }

        if ($closeModal) {
            $trigger['closeModal'] = true;
        }

        return response('')
            ->header('HX-Trigger', json_encode($trigger, JSON_THROW_ON_ERROR));
    }

    /**
     * Ambil daftar tahun ajaran untuk dropdown (sorted by start_date desc).
     */
    private function getAcademicYearsOptions()
    {
        return CoreAcademicYear::orderBy('start_date', 'desc')->get();
    }

    /**
     * Ambil daftar semester untuk dropdown sumber duplikasi rombel (sorted by start_date desc).
     */
    private function getSemestersOptions()
    {
        return CoreSemester::with('academicYear')->orderBy('start_date', 'desc')->get();
    }
}
