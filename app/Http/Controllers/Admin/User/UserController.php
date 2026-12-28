<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\CoreApp;
use App\Models\Data;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Mengambil id aplikasi "Pintar" saat ini dari tabel core_apps (berdasarkan `code`).
     * Kode app diambil dari config('app.code'), default 'pintar'. Di-cache 1 hari
     * supaya tidak query berulang. UUID di fallback hanya jaring pengaman terakhir
     * (nilai id 'pintar' di tabel core_apps saat ini), bukan sumber kebenaran utama.
     */
    protected function currentAppId(): string
    {
        $appCode = config('app.code', 'pintar');

        return Cache::remember("core_app_id:{$appCode}", now()->addDay(), function () use ($appCode) {
            return CoreApp::where('code', $appCode)->value('id')
                ?? '0fdb4b2f-4a54-4a00-83c5-f5c4dd9b509b';
        });
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $roleFilter = $request->input('role');

        // Samakan sumber id aplikasi dengan proses tambah & edit role
        $appId = $this->currentAppId();

        // Karena tabel user_roles tidak memiliki app_id (role bersifat global),
        // kita ambil semua role untuk ditampilkan di dropdown.
        $roles = UserRole::all();

        // Kueri Dasar: Hanya user yang terikat dengan aplikasi Pintar
        $query = User::query()
            ->whereHas('roles', function ($q) use ($appId) {
                // Memfilter user yang memiliki akses ke aplikasi Pintar
                // Menggunakan tabel pivot yang benar: user_app_roles
                $q->where('user_app_roles.app_id', $appId);
            })
            ->with([
                'staff.vault',
                // Eager loading HANYA untuk role aplikasi Pintar
                'roles' => function ($q) use ($appId) {
                    // Menggunakan tabel pivot yang benar: user_app_roles
                    $q->where('user_app_roles.app_id', $appId);
                }
            ]);

        // Filter Pencarian Teks
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', '%' . $search . '%')
                    ->orWhereHas('staff', function ($staffQuery) use ($search) {
                        $staffQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter Berdasarkan Role dari Dropdown
        if ($roleFilter) {
            $query->whereHas('roles', function ($roleQuery) use ($roleFilter, $appId) {
                $roleQuery->where('name', $roleFilter)
                    ->where('user_app_roles.app_id', $appId); // Validasi ganda dengan nama tabel yang benar
            });
        }

        $data = $query->paginate(10)->appends($request->query());

        if ($request->header('HX-Request')) {
            return view('pages.admin.users.partials._table', compact('data', 'search', 'roles'));
        }

        return view('pages.admin.users.index', compact('data', 'search', 'roles'));
    }

    // ========================================================================
    // TAMBAH (buat akun baru ATAU beri akses Pintar ke akun yang sudah ada)
    // ========================================================================

    public function create()
    {
        return view('pages.admin.users.partials._modal-create', $this->createFormData());
    }

    public function store(Request $request)
    {
        $request->merge(['username' => trim((string) $request->input('username'))]);

        // Staf yang sudah punya akun (mis. dari SIMKA): akun dipakai apa adanya.
        $existing = User::where('staff_id', (string) $request->input('staff_id'))->first();

        /** @var \App\Models\Data|null $staff */
        $staff = null;

        $validator = Validator::make($request->all(), [
            'staff_id' => ['required', 'string'],
            'username' => $existing ? ['nullable'] : [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                'not_regex:/^[0-9]{10,20}$/', // angka 10-20 digit dianggap NIP saat login
                Rule::unique('users', 'username'),
            ],
            'role_id'  => ['required', 'exists:user_roles,id'],
        ], [
            'required'           => ':attribute wajib diisi.',
            'unique'             => ':attribute sudah digunakan.',
            'regex'              => ':attribute hanya boleh berisi huruf, angka, titik, garis bawah, dan strip.',
            'username.not_regex' => 'Username tidak boleh seluruhnya berupa angka 10-20 digit.',
            'min'                => ':attribute minimal :min karakter.',
            'max'                => ':attribute maksimal :max karakter.',
            'exists'             => ':attribute tidak valid.',
        ], [
            'staff_id' => 'Staf',
            'username' => 'Username',
            'role_id'  => 'Role',
        ]);

        $validator->after(function ($v) use ($request, $existing, &$staff) {
            if ($v->errors()->has('staff_id')) {
                return;
            }
            $staff = $this->availableStaff()->find($request->input('staff_id'));
            if (! $staff) {
                $v->errors->add('staff_id', 'Staf tidak ditemukan, tidak aktif, atau sudah memiliki akses Pintar.');
            } elseif ($existing && $existing->status !== 'active') {
                $v->errors->add('staff_id', 'Akun staf ini nonaktif sehingga tidak dapat diberi akses.');
            } elseif (! $existing && blank($staff->vault?->phone_number)) {
                $v->errors->add('staff_id', 'Nomor telepon staf belum terdata, kata sandi awal tidak bisa dibuat.');
            }
        });

        if ($validator->fails()) {
            $request->flash();

            /** @var \Illuminate\View\View $view */
            $view = view('pages.admin.users.partials._modal-create', $this->createFormData());

            return $view->withErrors($validator->errors());
        }

        // TAMBAHAN: Pengecekan ini memuaskan Intelephense bahwa $staff pasti bukan null 
        // setelah validasi berhasil.
        if (!$staff) {
            abort(422, 'Data staf tidak valid.');
        }

        $appId    = $this->currentAppId();
        $password = $existing ? null : 'MySch' . $staff->vault->phone_number . '*';
        $username = $existing?->username ?? $request->input('username');

        DB::transaction(function () use ($request, $existing, $staff, $appId, $password, $username) {
            $userId = $existing?->id ?? User::create([
                'staff_id' => $staff->id, // Tidak akan error lagi
                'username' => $username,
                'password' => $password, // di-hash otomatis oleh cast 'hashed'
                'status'   => 'active',
            ])->id;

            DB::table('user_app_roles')
                ->where('user_id', $userId)
                ->where('app_id', $appId)
                ->delete();

            DB::table('user_app_roles')->insert([
                'id'         => (string) Str::uuid(),
                'user_id'    => $userId,
                'app_id'     => $appId,
                'role_id'    => $request->input('role_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // Kata sandi awal hanya ditampilkan sekali, di alert ini.
        $text = $existing
            ? "Akun {$username} diberi akses Pintar. Username dan kata sandi tidak diubah."
            : "Akun {$username} berhasil dibuat. Kata sandi awal: {$password}";

        return response()->noContent()->header('HX-Trigger', json_encode([
            'close-modal'  => true,
            'refreshTable' => true,
            'showAlert'    => ['icon' => 'success', 'title' => 'Berhasil!', 'text' => $text],
        ]));
    }

    /**
     * Staf aktif, punya data vault, dan belum punya role di Pintar.
     * Boleh sudah punya akun dari aplikasi lain.
     */
    private function availableStaff()
    {
        $appId = $this->currentAppId();

        return Data::query()
            ->where('staff_data.status', 'active')
            ->whereHas('vault')
            ->whereNotIn('staff_data.id', User::query()
                ->whereNotNull('staff_id')
                ->whereHas('roles', fn($q) => $q->where('user_app_roles.app_id', $appId))
                ->select('staff_id'))
            ->orderBy('name');
    }

    private function createFormData(): array
    {
        $staff    = $this->availableStaff()->get();
        $accounts = User::whereIn('staff_id', $staff->pluck('id'))->pluck('username', 'staff_id')->all();
        $roles    = UserRole::orderBy('name')->get();

        return [
            'staffOptions'     => $staff->map(fn($s) => ['value' => $s->id, 'label' => $s->name_with_title])->values()->all(),
            'existingAccounts' => (object) $accounts,
            'roles'            => $roles,
            'defaultRoleId'    => $roles->firstWhere('name', 'admin')?->id,
        ];
    }

    public function editRole(User $user)
    {
        $appId = $this->currentAppId();
        $roles = UserRole::orderBy('name')->get();

        $selectedRoleId = $user->roles()
            ->wherePivot('app_id', $appId)
            ->value('user_roles.id');

        return view('pages.admin.users.partials._modal-edit-role', compact('user', 'roles', 'selectedRoleId'));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:user_roles,id',
        ]);

        $appId  = $this->currentAppId();
        $roleId = $validated['role_id'];

        DB::transaction(function () use ($user, $appId, $roleId) {
            // Hapus dulu assignment role user ini khusus untuk app saat ini
            DB::table('user_app_roles')
                ->where('user_id', $user->id)
                ->where('app_id', $appId)
                ->delete();

            // Simpan 1 role yang dipilih
            DB::table('user_app_roles')->insert([
                'id'         => (string) Str::uuid(),
                'user_id'    => $user->id,
                'app_id'     => $appId,
                'role_id'    => $roleId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return response()->noContent()->header('HX-Trigger', json_encode([
            'close-modal'  => true,
            'refreshTable' => true,
            'showAlert'    => [
                'icon'  => 'success',
                'title' => 'Berhasil!',
                'text'  => 'Hak akses pengguna berhasil diperbarui.',
            ],
        ]));
    }

    public function editPassword(User $user)
    {
        $phone = optional($user->staff?->vault)->phone_number;

        return view('pages.admin.users.partials._modal-edit-password', compact('user', 'phone'));
    }

    public function updatePassword(User $user)
    {
        $phone = optional($user->staff?->vault)->phone_number;

        if (! $phone) {
            return response()->noContent()->header('HX-Trigger', json_encode([
                'showAlert' => [
                    'icon'  => 'error',
                    'title' => 'Gagal!',
                    'text'  => 'Nomor telepon pengguna belum terdata, kata sandi tidak bisa direset ke default.',
                ],
            ]));
        }

        $defaultPassword = 'MySch' . $phone . '*';

        $user->update([
            // Otomatis di-hash oleh cast 'password' => 'hashed' pada model User
            'password' => $defaultPassword,
        ]);

        return response()->noContent()->header('HX-Trigger', json_encode([
            'close-modal' => true,
            'showAlert'   => [
                'icon'  => 'success',
                'title' => 'Berhasil!',
                'text'  => 'Kata sandi pengguna berhasil direset ke default.',
            ],
        ]));
    }
}
