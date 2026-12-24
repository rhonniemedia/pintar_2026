<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Fix Intelephense: Cast disk ke FilesystemAdapter
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('r2');

        $photoUrl = $user->staff?->photo ? $disk->url($user->staff->photo) : null;

        $userData = [
            'name'      => $user->name ?? $user->staff->name ?? 'Pengguna',
            'email'     => $user->staff->vault->email ?? $user->email ?? null,
            'telephone' => $user->staff->vault->phone_number ?? null,
            'nip'       => $user->staff->vault->nip ?? null,
            'role'      => $user->roles->first()->name ?? 'Administrator',
            'photo'     => $photoUrl,
        ];

        return view('pages.admin.profile.index', compact('userData'));
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();
        $staff = $user->staff;

        if (! $staff) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data staf tidak ditemukan, foto tidak dapat disimpan.',
            ], 422);
        }

        $oldPhoto = $staff->photo;
        $path = $request->file('photo')->store('staff-profiles', 'r2');
        $staff->update(['photo' => $path]);

        // Fix Intelephense: Gunakan variabel $disk yang sudah di-cast
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('r2');

        if ($oldPhoto && $disk->exists($oldPhoto)) {
            $disk->delete($oldPhoto);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Foto profil berhasil diperbarui.',
            'photo_url' => $disk->url($path),
        ]);
    }

    public function editData(Request $request)
    {
        $user = $request->user();
        return view('pages.admin.profile.partials._modal-edit-data', compact('user'));
    }

    public function updateData(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'telephone' => 'required|numeric|digits_between:10,15',
        ], [
            'telephone.required'       => 'Nomor telepon wajib diisi.',
            'telephone.numeric'        => 'Nomor telepon hanya boleh berisi angka.',
            'telephone.digits_between' => 'Nomor telepon harus terdiri dari 10 hingga 15 digit.',
        ]);

        if ($validator->fails()) {
            /** @var \Illuminate\View\View $view */
            $view = view('pages.admin.profile.partials._modal-edit-data', compact('user'));
            return $view->withErrors($validator);
        }

        if ($user->staff && $user->staff->vault) {
            $user->staff->vault->update([
                'phone_number' => $request->telephone,
            ]);
        }

        return response('')->header('HX-Trigger', json_encode([
            'profileUpdated' => [
                'telephone' => $request->telephone,
                'message'   => 'Data profil berhasil diperbarui.'
            ]
        ]));
    }

    public function editPassword(Request $request)
    {
        $user = $request->user();
        return view('pages.admin.profile.partials._modal-edit-password', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'current_password'          => ['required', 'current_password'],
            'new_password'              => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi tidak cocok dengan data kami.',
            'new_password.required'             => 'Kata sandi baru wajib diisi.',
            'new_password.min'                  => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed'            => 'Konfirmasi sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            /** @var \Illuminate\View\View $view */
            $view = view('pages.admin.profile.partials._modal-edit-password', compact('user'));
            return $view->withErrors($validator);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response('')->header('HX-Trigger', json_encode([
            'passwordUpdated' => [
                'message' => 'Kata sandi Anda berhasil diperbarui.'
            ]
        ]));
    }
}
