<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictReadOnlyUser
{
    /**
     * Daftar rute yang BOLEH diakses user baca-saja.
     * Rute di luar daftar ini otomatis ditolak, termasuk rute baru.
     */
    private const ALLOWED = [
        'admin.home',

        // POST, tetapi hanya menyimpan semester yang dilihat ke session
        'admin.academic-period.update',
        'admin.academic-period.reset',

        'admin.students.search',
        'admin.students.data.index',
        'admin.students.detail.*',
        'admin.students.floating.index',
        'admin.students.group.index',
        'admin.students.group.show',
        'admin.students.transfer.in.index',
        'admin.students.transfer.out.index',
        'admin.students.transfer.out.show',
        'admin.students.graduates.*',
        'admin.students.history.*',

        // Akun milik sendiri (foto, data diri, password)
        'admin.profile.*',

        // Cetak/unduh. Laporan rekapitulasi (students.reports.*) tidak diizinkan
        // Hapus tanda // untuk membolehkan yang lain
        'admin.students.attendance.*',             // daftar hadir
        'admin.students.data.export',              // ekspor data siswa
        // 'admin.students.floating.export',       // ekspor siswa mengambang
        // 'admin.students.data.print.*',          // biodata & surat pernyataan
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->isReadOnly() && ! $request->routeIs(...self::ALLOWED)) {
            abort(403, 'Akun Anda hanya memiliki akses baca.');
        }

        return $next($request);
    }
}
