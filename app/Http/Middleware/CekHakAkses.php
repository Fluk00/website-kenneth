<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use DB;
use Session;

class CekHakAkses
{
    /**
     * Cek hak akses menu (sp_global_menu getmenu → listmenu).
     * 4 Des 2026: akses ditolak diarahkan ke Beranda baru (dulu ke /index = Dashboard lama),
     * daftar menu dibagikan ke view sebagai $menuSaya supaya sidebar baru bisa menyembunyikan menu yang tidak boleh,
     * dan parameter SP memakai binding.
     */
    public function handle(Request $request, Closure $next, $tes)
    {
        $user = Auth::guard('admin')->user();
        $menu = [];
        try {
            $rows = DB::select("CALL sp_global_menu ('getmenu',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [
                (string) Session::get('temph1'), (string) Session::get('temph2'), (string) Session::get('temph3'), (string) Session::get('temph4'),
                (string) ($user->id_member ?? ''), (string) Session::get('ip'), (string) Session::get('browser'), (string) ($user->id_group ?? ''),
            ]);
            $menu = array_values(array_filter(array_map('trim', explode(',', (string) ($rows[0]->listmenu ?? '')))));
        } catch (\Throwable $e) {
            $menu = [];
        }
        View::share('menuSaya', $menu);

        if ($tes == 'all' || in_array($tes, $menu)) {
            return $next($request);
        }

        $pesan = 'Anda belum punya akses ke menu ini. Hubungi admin gereja.';
        if ($request->expectsJson()) {
            return response()->json(['status' => false, 'message' => $pesan], 403);
        }
        return redirect('/beranda')->with('akses_ditolak', $pesan);
    }
}
