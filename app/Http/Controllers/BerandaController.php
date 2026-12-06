<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use DB;
use Session;

/**
 * Dashboard baru inChurch (redesign 2026), dipasang berdampingan dengan dashboard lama.
 * Tidak mengubah HomeController; dashboard lama (/index) tetap jalan.
 */
class BerandaController extends Controller
{
    public function __construct()
    {
        // renunganTamu: halaman publik (tautan renungan yang dibagikan)
        $this->middleware('auth:admin')->except(['renunganTamu']);
    }

    /**
     * Dashboard baru (redesign 2026). Data sama dengan index(), tampilan baru.
     * Rute: /beranda. Dashboard lama (/index) tetap ada sampai disetujui untuk dihapus.
     */
    public function index()
    {
        $this->shareFoto();
        $user = Auth::guard('admin')->user();
        // sama dengan HomeController@index: aksi + 30 parameter kosong
        $slide    = $this->sp('sp_landing', 'sel_slideshow', [], false);
        $aniv     = $this->sp('sp_landing', 'sel_anniversary', [], false);
        $news     = $this->sp('sp_landing', 'sel_news', [], false);
        $offering = $this->sp('sp_landing', 'sel_offering', [], false);
        $events   = $this->sp('sp_landing', 'sel_events', [], false);

        $jam = (int) now('Asia/Jakarta')->format('G');
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $nama = trim($user->namemember ?? $user->username ?? '');
        $namaDepan = $nama !== '' ? explode(' ', $nama)[0] : '';

        return view('v2.beranda', compact('slide', 'aniv', 'news', 'offering', 'events', 'salam', 'nama', 'namaDepan', 'user'));
    }

    /**
     * Foto untuk avatar di layout. Foto ada di data jemaat (sel_profile), bukan di akun login,
     * jadi disimpan di session sekali, dan diperbarui setiap halaman Profil / Ubah profil dibuka.
     */
    protected function shareFoto($p = null)
    {
        if ($p) {
            session(['v2_foto' => trim((string) ($p->photomember ?? ''))]);
        } elseif (!session()->has('v2_foto')) {
            try {
                $rows = $this->sp('sp_chc_member', 'sel_profile', [11 => Auth::guard('admin')->user()->id_member ?? '']);
                session(['v2_foto' => trim((string) ($rows[0]->photomember ?? ''))]);
            } catch (\Throwable $e) {
                session(['v2_foto' => '']);
            }
        }
        View::share('fotoSaya', session('v2_foto', ''));
        // Mode gelap: dibaca sekali dari sp_chc_member('sel_config') lalu disimpan di session
        if (!session()->has('v2_gelap')) {
            $gelap = false;
            try {
                $c = $this->sp('sp_chc_member', 'sel_config')[0] ?? null;
                if ($c && !isset($c->message)) {
                    foreach (get_object_vars($c) as $k => $v) {
                        if (stripos($k, 'darkmode') !== false) {
                            $gelap = in_array(strtolower(trim((string) $v)), ['1', 'on', 'true', 'y', 'yes'], true);
                            break;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $gelap = false;
            }
            session(['v2_gelap' => $gelap]);
        }
        View::share('modeGelap', (bool) session('v2_gelap', false));
    }

    /** Parameter standar SP (temph1-4, id_user, ip, browser) */
    protected function ctx()
    {
        return [
            Session::get('temph1'), Session::get('temph2'), Session::get('temph3'), Session::get('temph4'),
            Auth::guard('admin')->user()->id_member ?? '1', Session::get('ip'), Session::get('browser'),
        ];
    }

    /** CALL sp_x('aksi', ...30 parameter) dengan binding; $extra = [posisi => nilai] (posisi 1-based setelah aksi) */
    protected function sp($name, $aksi, array $extra = [], $withCtx = true)
    {
        $args = array_fill(0, 30, '');
        if ($withCtx) {
            foreach ($this->ctx() as $i => $v) {
                $args[$i] = (string) $v;
            }
        }
        foreach ($extra as $pos => $v) {
            $args[$pos - 1] = (string) $v;
        }
        return DB::select("CALL $name (?" . str_repeat(',?', 30) . ")", array_merge([$aksi], $args));
    }

    /** /renungan  dan  /renungan?tanggal=YYYY-MM-DD */
    public function renungan(Request $request)
    {
        $this->shareFoto();
        $tz = 'Asia/Jakarta';
        $bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $hr  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $tampil = (string) $request->query('tampil', '');
        if (!in_array($tampil, ['', 'terpopuler', 'dibagikan', 'tersimpan'], true)) $tampil = '';
        $ambil = function ($aksi, array $extra = []) {
            try { $r = $this->sp('sp_chc_devotional', $aksi, $extra); } catch (\Throwable $e) { return []; }
            return isset($r[0]->message) ? [] : $r;
        };
        $d = null; $daftar = []; $sebelum = null; $sesudah = null; $tanggalTeks = ''; $label = 'Renungan';

        if ($tampil === 'terpopuler') {
            $d = $ambil('sel_one_topreading')[0] ?? null; $label = 'Renungan terpopuler';
        } elseif ($tampil === 'dibagikan') {
            $d = $ambil('sel_one_topsharing')[0] ?? null; $label = 'Paling banyak dibagikan';
        } elseif ($tampil === 'tersimpan') {
            $label = 'Renungan tersimpan';
            $id = (string) $request->query('id', '');
            if ($id !== '' && preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) {
                // sel_mybookmark_click: id renungan di parameter ke-8 (sama dengan WelcomeController@mybookmarkclick)
                $d = $ambil('sel_mybookmark_click', [8 => $id])[0] ?? null;
            } else {
                $daftar = $ambil('sel_mybookmark');
            }
        } else {
            $hariIni = now($tz)->startOfDay();
            $tgl = $hariIni->copy();
            $q = (string) $request->query('tanggal', '');
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $q)) {
                try { $tgl = \Carbon\Carbon::createFromFormat('Y-m-d', $q, $tz)->startOfDay(); } catch (\Throwable $e) { $tgl = $hariIni->copy(); }
                if ($tgl->greaterThan($hariIni)) $tgl = $hariIni->copy();
            }
            $isToday = $tgl->equalTo($hariIni);
            // sel_one_bydate: tanggal di parameter ke-11 (sama seperti WelcomeController@datedisplay)
            $d = ($isToday ? $ambil('sel_now_loggeduser') : $ambil('sel_one_bydate', [11 => $tgl->format('Y-m-d')]))[0] ?? null;
            $sebelum = $tgl->copy()->subDay()->format('Y-m-d');
            $sesudah = $isToday ? null : $tgl->copy()->addDay()->format('Y-m-d');
            $tanggalTeks = $hr[(int) $tgl->format('w')] . ', ' . (int) $tgl->format('j') . ' ' . $bln[(int) $tgl->format('n') - 1] . ' ' . $tgl->format('Y');
            $label = $isToday ? 'Renungan hari ini' : 'Renungan';
        }
        return view('v2.renungan', compact('d', 'daftar', 'tampil', 'label', 'sebelum', 'sesudah', 'tanggalTeks'));
    }

    /** POST /renungan/simpan : simpan renungan ke daftar tersimpan (sp_chc_devotional bookmark, sama dengan WelcomeController@bookmark) */
    public function renunganSimpan(Request $request)
    {
        $id = (string) $request->input('id', '');
        // Hanya kembali ke halaman di aplikasi ini (URL lengkap diawali url('/')), selain itu ke /renungan
        $kembali = (string) $request->input('kembali', '');
        $akar = rtrim(url('/'), '/') . '/';
        if (strpos($kembali, $akar) !== 0) $kembali = url('renungan');
        if (!preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) return redirect($kembali);
        $pesan = 'Renungan disimpan. Lihat di tab "Tersimpan".';
        try {
            $r = $this->sp('sp_chc_devotional', 'bookmark', [11 => $id]);
            $m = trim((string) ($r[0]->alertmessage ?? $r[0]->message ?? ''));
            if ($m !== '') $pesan = $m;
        } catch (\Throwable $e) {
            $pesan = 'Renungan belum bisa disimpan. Coba lagi.';
        }
        return redirect($kembali)->with('ok', $pesan);
    }

    /** GET /guestdevotional/{id} dan /mydevotional : renungan untuk tamu (tanpa login). Parameter memakai binding (dulu disisipkan langsung ke SQL). */
    public function renunganTamu($id = null)
    {
        $id = (string) ($id ?? '');
        if ($id !== '' && !preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) abort(404);
        try {
            $rows = $this->sp('sp_chc_devotional', 'sel_now_nonloggeduser', [1 => 'ic1', 2 => 'ic2', 3 => 'ic3', 4 => 'ic4', 5 => '1', 11 => $id], false);
        } catch (\Throwable $e) {
            $rows = [];
        }
        $d = isset($rows[0]->message) ? null : ($rows[0] ?? null);
        return view('v2.renungan_tamu', compact('d'));
    }

    /** /acara : daftar acara dari sp_landing (sama dengan beranda, semua baris) */
    public function acara()
    {
        $this->shareFoto();
        $events = $this->sp('sp_landing', 'sel_events', [], false);
        return view('v2.acara', compact('events'));
    }

    /** /mycard : kartu anggota (tampilan baru 4 Des 2026; data sama dengan WelcomeController@mycard) */
    public function kartu()
    {
        $this->shareFoto();
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $rows = $this->sp('sp_chc_member', 'sel_mycard', [], true);
        if (isset($rows[0]->message)) {
            return redirect('/logout_error');
        }
        $k = $rows[0] ?? null;
        $qr = '';
        if ($k) {
            $isi = trim((string) ($k->numbermember ?? '')) !== '' ? (string) $k->numbermember : (string) $id;
            try {
                $qr = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(120)->margin(0)->generate('INCH-MEMBER:' . $isi);
            } catch (\Throwable $e) {
                $qr = '';
            }
        }
        return view('v2.kartu', compact('k', 'qr'));
    }

    /** /profil : profil saya (tampilan baru; ubah data masih lewat /myprofile) */
    public function profil()
    {
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $profile    = $this->sp('sp_chc_member', 'sel_profile', [11 => $id]);
        $education  = $this->sp('sp_chc_member', 'sel_profile_education_all', [11 => $id]);
        $occupation = $this->sp('sp_chc_member', 'sel_profile_occupation_all', [11 => $id]);
        $expertise  = $this->sp('sp_chc_member', 'sel_profile_expertise_all', [11 => $id]);
        $ministry   = $this->sp('sp_chc_member', 'sel_profile_ministry_all', [11 => $id]);
        $commission = $this->sp('sp_chc_member', 'sel_profile_commission_all', [11 => $id]);
        $p = $profile[0] ?? null;
        $this->shareFoto($p);
        return view('v2.profil', compact('p', 'education', 'occupation', 'expertise', 'ministry', 'commission'));
    }

    /** /jemaat : direktori jemaat yang bersedia ditampilkan (sama dengan /mymember) */
    public function jemaat()
    {
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $this->shareFoto();
        $data = $this->sp('sp_chc_member', 'search_default_isdisplayed', [11 => $id]);
        if (isset($data[0]->message)) {
            return redirect('/logout_error');
        }
        return view('v2.jemaat', compact('data'));
    }

    /** /myqrscan : scan QR acara (logika sama dengan qrcode.qrscanner lama, kirim ke /scan-qr) */
    public function scanqr()
    {
        $this->shareFoto();
        return view('v2.scanqr');
    }

    /** /guest (menu Formulir tamu) : daftar tamu + catat tamu baru (form POST ke guest/add yang lama) */
    public function tamu(Request $request)
    {
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $this->shareFoto();
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $data = $q !== ''
            ? $this->sp('sp_chc_guest', 'search_simple', [12 => $q])
            : $this->sp('sp_chc_guest', 'sel_index_ab'); // sama dengan daftar tamu di halaman lama ($sel_ab)
        if (isset($data[0]->message)) {
            $data = [];
        }
        $organizations = $this->sp('sp_mst_church', 'sel_all_dropdown');
        if (isset($organizations[0]->message)) {
            $organizations = [];
        }
        return view('v2.tamu', compact('data', 'organizations', 'q'));
    }

    /** /profil/ubah : ubah foto, tentang saya, dan kontak (tampilan baru). Bagian lain masih lewat form lama. */
    public function profilUbah()
    {
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $rows = $this->sp('sp_chc_member', 'sel_profile', [11 => $id]);
        $p = $rows[0] ?? null;
        $this->shareFoto($p);
        return view('v2.profil_ubah', compact('p'));
    }

    /** POST /profil/ubah/tentang  (sama dengan MyProfileController@selfstore) */
    public function profilTentang(Request $request)
    {
        $request->validate(['description' => 'nullable|string|max:2000'], ['description.max' => 'Tentang saya maksimal 2.000 karakter.']);
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $this->sp('sp_chc_member', 'upd_profile_selfdescription_one', [11 => $id, 14 => trim((string) $request->input('description', ''))]);
        return redirect('profil/ubah#tentang')->with('ok', 'Tentang saya disimpan.');
    }

    /** POST /profil/ubah/kontak  (sama dengan MyProfileController@storecontact) */
    public function profilKontak(Request $request)
    {
        $hp = ['nullable', 'regex:/^\+?[0-9 ()\-]{8,20}$/'];
        $request->validate([
            'email' => 'required|email|max:150', 'phone1' => $hp, 'phone2' => $hp, 'phone3' => $hp,
        ], [
            'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email belum benar.',
            'phone1.regex' => 'No. HP utama hanya boleh angka (8–20 digit).',
            'phone2.regex' => 'No. HP kedua hanya boleh angka (8–20 digit).',
            'phone3.regex' => 'No. telepon lain hanya boleh angka (8–20 digit).',
        ]);
        $bersih = function ($v) { return preg_replace('/[^0-9+]/', '', (string) $v); };
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $this->sp('sp_chc_member', 'upd_profile_contact_one', [
            11 => $id, 14 => strtolower(trim((string) $request->input('email'))),
            15 => $bersih($request->input('phone1')), 16 => $bersih($request->input('phone2')), 17 => $bersih($request->input('phone3')),
        ]);
        return redirect('profil/ubah#kontak')->with('ok', 'Kontak disimpan.');
    }

    /** /contact (menu inCharge) : kontak & bantuan versi sederhana */
    public function kontak()
    {
        $this->shareFoto();
        return view('v2.kontak');
    }

    /** /privacy (menu inCharge) : ringkasan kebijakan privasi */
    public function privasi()
    {
        $this->shareFoto();
        return view('v2.privasi');
    }

    /** /myhelp (menu inCharge) : bantuan / FAQ */
    public function bantuan()
    {
        $this->shareFoto();
        return view('v2.bantuan');
    }

    /** /mysetting (menu inCharge) : pengaturan versi sederhana, data dari sp_chc_member sel_config */
    public function pengaturan()
    {
        $this->shareFoto();
        $rows = $this->sp('sp_chc_member', 'sel_config');
        if (isset($rows[0]->message)) {
            return redirect('/logout_error');
        }
        $c = $rows[0] ?? null;
        $nilai = function ($kata) use ($c) {
            if (!$c) return false;
            foreach (get_object_vars($c) as $k => $v) {
                if (stripos($k, $kata) !== false) {
                    return in_array(strtolower(trim((string) $v)), ['1', 'on', 'true', 'y', 'yes'], true);
                }
            }
            return false;
        };
        $set = [
            'notif'   => $nilai('notifdevotional'),
            'publik'  => $nilai('profilepublic'),
            'usher'   => $nilai('usherenabled'),
            'gelap'   => $nilai('darkmode'),
        ];
        session(['v2_gelap' => $set['gelap']]);
        View::share('modeGelap', $set['gelap']);
        return view('v2.pengaturan', compact('set'));
    }

    /**
     * POST /mysetting : simpan lewat sp_chc_member('upd_config'), lalu kembali ke halaman ini.
     * Kolom config di database berupa angka: kirim '1' / '0' (kiriman 'on' terbaca 0 dan mematikan semua setelan).
     */
    public function pengaturanSimpan(Request $request)
    {
        $v = function ($k) use ($request) { return in_array((string) $request->input($k), ['on', '1'], true) ? '1' : '0'; };
        $status = $v('configisusherenabled') === '1' ? 1 : 0;   // perilaku lama: status = nilai toggle terakhir
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $rows = $this->sp('sp_chc_member', 'upd_config', [
            11 => $id, 12 => $v('configisdarkmode'), 13 => $v('configisprofilepublic'),
            14 => $v('configisnotifdevotional'), 15 => $v('configisusherenabled'), 30 => $status,
        ]);
        if (isset($rows[0]->message)) {
            return redirect('/logout_error');
        }
        session(['v2_gelap' => $v('configisdarkmode') === '1']);
        return redirect('mysetting')->with('ok', 'Pengaturan disimpan.');
    }

    /* ===================== Detail profil (tampilan baru, 4 Des 2026) =====================
       Menggantikan halaman lama /myprofile/info, address, member, family, socialmedia.
       Prosedur simpan sama dengan MyProfileController (upd_profile_*_one), posisi parameter tidak diubah. */

    /** Nilai bawaan kosong dari database ('UNDEFINED', '0000-00-00', 'null') dianggap kosong */
    private function pfNilai($v)
    {
        $v = trim((string) $v);
        return preg_match('/^(UNDE?FINE?D+|0000-00-00.*|null|-+)$/i', $v) ? '' : $v;
    }

    private function pfTgl($v)
    {
        $v = $this->pfNilai($v);
        return preg_match('/^(\d{4}-\d{2}-\d{2})/', $v, $m) ? $m[1] : '';
    }

    /** Daftar pilihan dropdown dari sp_mst_*('sel_all_dropdown') => [id => nama] */
    private function pfOpsi($sp, $kolomId, $kolomNama, array $extra = [])
    {
        try {
            $rows = $this->sp($sp, 'sel_all_dropdown', $extra);
        } catch (\Throwable $e) {
            return [];
        }
        if (isset($rows[0]->message)) {
            return [];
        }
        $o = [];
        foreach ($rows as $r) {
            $id = trim((string) ($r->$kolomId ?? ''));
            if ($id !== '') {
                $nm = trim((string) ($r->$kolomNama ?? $id));
                $o[$id] = preg_match('/^UNDE?FINE?D+$/i', $nm) ? 'Belum ditentukan' : $nm;
            }
        }
        return $o;
    }

    /** Satu baris profil milik akun yang login, atau null bila sesi tidak sah */
    private function pfBaris($aksi)
    {
        $id = Auth::guard('admin')->user()->id_member ?? '';
        $rows = $this->sp('sp_chc_member', $aksi, [11 => $id]);
        if (isset($rows[0]->message)) {
            return null;
        }
        return $rows[0] ?? (object) [];
    }

    private function pfForm($judul, $aksi, $keterangan, array $bagian)
    {
        $this->shareFoto();
        return view('v2.profil_form', compact('judul', 'aksi', 'keterangan', 'bagian'));
    }

    /** Definisi satu kolom form */
    private function f($nama, $label, $jenis, $nilai = '', array $lain = [])
    {
        return array_merge(['nama' => $nama, 'label' => $label, 'jenis' => $jenis, 'nilai' => (string) $nilai], $lain);
    }

    private function pfId()
    {
        return 'string|max:40|regex:/^[A-Za-z0-9_\-\.]*$/';
    }

    private function pfMe()
    {
        return Auth::guard('admin')->user()->id_member ?? '';
    }

    /* ---------- Data diri: GET/POST /myprofile/info ---------- */
    public function dataDiri()
    {
        $d = $this->pfBaris('sel_profile_basicinfo_one');
        if ($d === null) return redirect('/logout_error');
        $n = function ($k) use ($d) { return $this->pfNilai($d->$k ?? ''); };
        $bagian = [
            ['Identitas', [
                $this->f('namemember', 'Nama lengkap', 'text', $n('name') !== '' ? $n('name') : $n('namemember'), ['wajib' => true, 'max' => 150]),
                $this->f('nickname', 'Nama panggilan', 'text', $n('nickname'), ['max' => 100]),
                $this->f('id_gender', 'Jenis kelamin', 'select', $n('id_gender'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_gender', 'id_gender', 'namegender', [11 => $this->pfMe()])]),
                $this->f('birthdate', 'Tanggal lahir', 'date', $this->pfTgl($d->birthdate ?? ''), ['wajib' => true]),
                $this->f('id_city', 'Kota lahir', 'select', $n('idcity1'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_city', 'id_city', 'namecity')]),
                $this->f('id_blood', 'Golongan darah', 'select', $n('id_blood'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_blood', 'id_blood', 'nameblood')]),
                $this->f('id_ethnic', 'Suku', 'select', $n('id_ethnic'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_ethnic', 'id_ethnic', 'nameethnic')]),
            ]],
            ['Wilayah gereja', [
                $this->f('id_region', 'Wilayah', 'select', $n('id_region'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_region', 'id_region', 'nameregion')]),
                $this->f('id_sector', 'Sektor', 'select', $n('id_sector'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_sector', 'id_sector', 'namesector')]),
                $this->f('id_pooling', 'Kelompok', 'select', $n('id_pooling'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_pooling', 'id_pooling', 'namepooling')]),
                $this->f('id_wind', 'Arah mata angin', 'select', $n('id_wind'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_wind', 'id_wind', 'namewind')]),
            ]],
            ['Lainnya', [
                $this->f('isreborn', 'Sudah lahir baru', 'check', $n('isreborn')),
                $this->f('isallowasblooddonor', 'Bersedia menjadi donor darah', 'check', $n('isallowasblooddonor')),
            ]],
        ];
        return $this->pfForm('Data diri', 'myprofile/info', '', $bagian);
    }

    public function dataDiriSimpan(Request $request)
    {
        $id = 'required|' . $this->pfId();
        $request->validate([
            'namemember' => 'required|string|max:150', 'nickname' => 'nullable|string|max:100',
            'birthdate' => 'required|date_format:Y-m-d|before:tomorrow',
            'id_gender' => $id, 'id_city' => $id, 'id_blood' => $id, 'id_ethnic' => $id,
            'id_region' => $id, 'id_sector' => $id, 'id_pooling' => $id, 'id_wind' => $id,
        ], [
            'required' => ':attribute wajib diisi.', 'birthdate.date_format' => 'Format tanggal lahir belum benar.',
            'birthdate.before' => 'Tanggal lahir tidak boleh di masa depan.', 'max' => ':attribute terlalu panjang.', 'regex' => 'Pilihan :attribute tidak valid.',
        ], [
            'namemember' => 'Nama lengkap', 'nickname' => 'Nama panggilan', 'birthdate' => 'Tanggal lahir', 'id_gender' => 'Jenis kelamin', 'id_city' => 'Kota lahir',
            'id_blood' => 'Golongan darah', 'id_ethnic' => 'Suku', 'id_region' => 'Wilayah', 'id_sector' => 'Sektor', 'id_pooling' => 'Kelompok', 'id_wind' => 'Arah mata angin',
        ]);
        // Foto tidak diambil dari form (di halaman lama berupa kolom readonly): pakai nilai tersimpan supaya tidak terhapus
        $lama = $this->pfBaris('sel_profile_basicinfo_one');
        if ($lama === null) return redirect('/logout_error');
        $r = function ($k) use ($request) { return trim((string) $request->input($k, '')); };
        $this->sp('sp_chc_member', 'upd_profile_basicinfo_one', [
            11 => $this->pfMe(),
            12 => $r('id_gender'), 13 => $r('id_blood'), 14 => $r('id_city'), 15 => $r('id_ethnic'), 16 => $r('id_region'),
            17 => $r('id_sector'), 18 => $r('id_pooling'), 19 => $r('id_wind'),
            21 => $r('namemember'), 22 => $r('nickname'), 23 => $r('birthdate'), 24 => trim((string) ($lama->photomember ?? '')),
            25 => $request->input('isreborn') ? '1' : '0', 26 => $request->input('isallowasblooddonor') ? '1' : '0',
        ]);
        return redirect('myprofile/info')->with('ok', 'Data diri disimpan.');
    }

    /* ---------- Alamat: GET/POST /myprofile/address ---------- */
    public function alamat()
    {
        $d = $this->pfBaris('sel_profile_address_one');
        if ($d === null) return redirect('/logout_error');
        $n = function ($k) use ($d) { return $this->pfNilai($d->$k ?? ''); };
        $bagian = [
            ['Alamat tinggal', [
                $this->f('address', 'Alamat lengkap', 'textarea', $n('address'), ['wajib' => true, 'max' => 500, 'petunjuk' => 'Nama jalan, nomor rumah, RT/RW, kelurahan.']),
                $this->f('id_country', 'Negara', 'select', $n('id_country2'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_country', 'id_country', 'namecountry')]),
                $this->f('id_province', 'Provinsi', 'select', $n('id_province2'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_province', 'id_province', 'nameprovince')]),
                $this->f('id_city', 'Kota/kabupaten', 'select', $n('idcity2'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_city', 'id_city', 'namecity')]),
                $this->f('zipcode', 'Kode pos', 'text', $n('zipcode'), ['max' => 10, 'mode' => 'numeric']),
                $this->f('addressremark', 'Patokan / keterangan', 'text', $n('addressremark'), ['max' => 200]),
                $this->f('addresscode', 'Kode alamat', 'text', $n('addresscode'), ['max' => 50]),
            ]],
            ['Lokasi di peta', [
                $this->f('lokasi', '', 'lokasi', '', ['lat' => $n('latitude'), 'lng' => $n('longitude'), 'google' => $n('addressgoogle')]),
            ]],
            ['Perlawatan', [
                $this->f('isallowasvisitee', 'Bersedia dikunjungi (perlawatan)', 'check', $n('isallowasvisitee')),
            ]],
        ];
        return $this->pfForm('Alamat & peta', 'myprofile/address', '', $bagian);
    }

    public function alamatSimpan(Request $request)
    {
        $id = 'required|' . $this->pfId();
        $request->validate([
            'address' => 'required|string|max:500', 'id_country' => $id, 'id_province' => $id, 'id_city' => $id,
            'zipcode' => 'nullable|regex:/^[0-9]{3,10}$/', 'addressremark' => 'nullable|string|max:200', 'addresscode' => 'nullable|string|max:50',
            'latitude' => 'nullable|numeric|between:-90,90', 'longitude' => 'nullable|numeric|between:-180,180', 'addressgoogle' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.', 'zipcode.regex' => 'Kode pos hanya boleh angka.', 'numeric' => 'Lokasi peta tidak valid.',
            'between' => 'Lokasi peta tidak valid.', 'max' => ':attribute terlalu panjang.', 'regex' => 'Pilihan :attribute tidak valid.',
        ], ['address' => 'Alamat lengkap', 'id_country' => 'Negara', 'id_province' => 'Provinsi', 'id_city' => 'Kota/kabupaten', 'addressremark' => 'Patokan', 'addresscode' => 'Kode alamat']);
        $r = function ($k) use ($request) { return trim((string) $request->input($k, '')); };
        $lat = $r('latitude'); $lng = $r('longitude'); $google = $r('addressgoogle');
        if ($google === '' && $lat !== '' && $lng !== '') { $google = $lat . ', ' . $lng; }
        $this->sp('sp_chc_member', 'upd_profile_address_one', [
            11 => $this->pfMe(),
            12 => $r('id_country'), 13 => $r('id_province'), 14 => $r('id_city'), 15 => $google, 16 => $lat, 17 => $lng,
            18 => $r('address'), 19 => $r('addressremark'), 20 => $r('zipcode'), 21 => $request->input('isallowasvisitee') ? '1' : '0', 22 => $r('addresscode'),
        ]);
        return redirect('myprofile/address')->with('ok', 'Alamat disimpan.');
    }

    /* ---------- Keanggotaan: GET/POST /myprofile/member ----------
       Nomor & jenis keanggotaan diatur admin gereja (hanya tampil); jemaat mengisi tanggal baptis/sidi. */
    public function keanggotaan()
    {
        $d = $this->pfBaris('sel_profile_membership_one');
        if ($d === null) return redirect('/logout_error');
        $n = function ($k) use ($d) { return $this->pfNilai($d->$k ?? ''); };
        $jenis = $this->pfOpsi('sp_mst_membertype', 'id_membertype', 'namemembertype');
        $bagian = [
            ['Diatur admin gereja', [
                $this->f('', 'Jenis keanggotaan', 'tampil', $this->pfNilai(str_replace('Belum ditentukan', '', $jenis[$n('id_membertype')] ?? ''))),
                $this->f('', 'No. anggota', 'tampil', $n('numbermember')),
                $this->f('', 'No. registrasi', 'tampil', $n('numberregistermember')),
                $this->f('', 'Tanggal masuk keanggotaan', 'tampil', $this->pfTgl($d->dateinmembership ?? '')),
                $this->f('', 'Tanggal keluar keanggotaan', 'tampil', $this->pfTgl($d->dateoutmembership ?? '')),
            ]],
            ['Baptis & sidi', [
                $this->f('datechristening', 'Tanggal baptis anak', 'date', $this->pfTgl($d->datechristening ?? '')),
                $this->f('datebaptize', 'Tanggal baptis dewasa / sidi', 'date', $this->pfTgl($d->datebaptize ?? '')),
            ]],
        ];
        return $this->pfForm('Keanggotaan', 'myprofile/member', 'Hubungi admin gereja bila nomor atau jenis keanggotaan belum sesuai.', $bagian);
    }

    public function keanggotaanSimpan(Request $request)
    {
        $request->validate([
            'datechristening' => 'nullable|date_format:Y-m-d|before:tomorrow', 'datebaptize' => 'nullable|date_format:Y-m-d|before:tomorrow',
        ], ['date_format' => 'Format :attribute belum benar.', 'before' => ':attribute tidak boleh di masa depan.'],
           ['datechristening' => 'Tanggal baptis anak', 'datebaptize' => 'Tanggal baptis dewasa / sidi']);
        // Kolom yang diatur admin dikirim ulang dari database, bukan dari form
        $d = $this->pfBaris('sel_profile_membership_one');
        if ($d === null) return redirect('/logout_error');
        $db = function ($k) use ($d) { return trim((string) ($d->$k ?? '')); };
        $this->sp('sp_chc_member', 'upd_profile_membership_one', [
            11 => $this->pfMe(),
            12 => $db('id_membertype'), 14 => $db('numberregistermember'), 15 => $db('numbermember'),
            16 => $db('dateinmembership'), 17 => $db('dateoutmembership'),
            18 => trim((string) $request->input('datechristening', '')), 19 => trim((string) $request->input('datebaptize', '')),
        ]);
        return redirect('myprofile/member')->with('ok', 'Data keanggotaan disimpan.');
    }

    /* ---------- Keluarga: GET/POST /myprofile/family ---------- */
    public function keluarga()
    {
        $d = $this->pfBaris('sel_profile_family_one');
        if ($d === null) return redirect('/logout_error');
        $n = function ($k) use ($d) { return $this->pfNilai($d->$k ?? ''); };
        $bagian = [
            ['Status', [
                $this->f('id_statusmarriage', 'Status pernikahan', 'select', $n('id_statusmarriage'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_statusmarriage', 'id_statusmarriage', 'namestatusmarriage')]),
                $this->f('datemarriage', 'Tanggal pernikahan', 'date', $this->pfTgl($d->datemarriage ?? '')),
                $this->f('id_statusfamily', 'Kedudukan dalam keluarga', 'select', $n('id_statusfamily'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_statusfamily', 'id_statusfamily', 'namestatusfamily')]),
                $this->f('id_statusmember', 'Status jemaat', 'select', $n('id_statusmember'), ['wajib' => true, 'opsi' => $this->pfOpsi('sp_mst_statusmember', 'id_statusmember', 'namestatusmember')]),
            ]],
            ['Data keluarga (diatur admin gereja)', [
                $this->f('', 'Nama ayah', 'tampil', $n('namefather')),
                $this->f('', 'Nama ibu', 'tampil', $n('namemother')),
                $this->f('', 'Nama pasangan', 'tampil', $n('namespouse')),
                $this->f('', 'Kode keluarga', 'tampil', $n('familycodecurrent')),
                $this->f('', 'Kode keluarga lama', 'tampil', $n('familycodeold')),
            ]],
        ];
        return $this->pfForm('Keluarga', 'myprofile/family', '', $bagian);
    }

    public function keluargaSimpan(Request $request)
    {
        $id = 'required|' . $this->pfId();
        $request->validate([
            'id_statusmarriage' => $id, 'id_statusfamily' => $id, 'id_statusmember' => $id,
            'datemarriage' => 'nullable|date_format:Y-m-d|before:tomorrow',
        ], ['required' => ':attribute wajib dipilih.', 'regex' => 'Pilihan :attribute tidak valid.', 'date_format' => 'Format tanggal pernikahan belum benar.', 'before' => 'Tanggal pernikahan tidak boleh di masa depan.'],
           ['id_statusmarriage' => 'Status pernikahan', 'id_statusfamily' => 'Kedudukan dalam keluarga', 'id_statusmember' => 'Status jemaat']);
        $r = function ($k) use ($request) { return trim((string) $request->input($k, '')); };
        $this->sp('sp_chc_member', 'upd_profile_family_one', [
            11 => $this->pfMe(),
            12 => $r('id_statusfamily'), 13 => $r('id_statusmarriage'), 14 => $r('id_statusmember'), 15 => $r('datemarriage'),
        ]);
        return redirect('myprofile/family')->with('ok', 'Data keluarga disimpan.');
    }

    /* ---------- Media sosial: GET/POST /myprofile/socialmedia ---------- */
    public function mediaSosial()
    {
        $d = $this->pfBaris('sel_profile_socialmedia_one');
        if ($d === null) return redirect('/logout_error');
        $n = function ($k) use ($d) { return $this->pfNilai($d->$k ?? ''); };
        $bagian = [
            ['Akun media sosial', [
                $this->f('instagram', 'Instagram', 'text', $n('instagram'), ['max' => 200, 'contoh' => '@namaanda']),
                $this->f('facebook', 'Facebook', 'text', $n('facebook'), ['max' => 200]),
                $this->f('tiktok', 'TikTok', 'text', $n('tiktok'), ['max' => 200, 'contoh' => '@namaanda']),
                $this->f('twitter', 'X (Twitter)', 'text', $n('twitter'), ['max' => 200, 'contoh' => '@namaanda']),
                $this->f('linkedin', 'LinkedIn', 'text', $n('linkedin'), ['max' => 200]),
            ]],
        ];
        return $this->pfForm('Media sosial', 'myprofile/socialmedia', 'Opsional. Isi nama akun atau tautan profil.', $bagian);
    }

    public function mediaSosialSimpan(Request $request)
    {
        $aturan = 'nullable|string|max:200|not_regex:/[<>"]/';
        $request->validate(['instagram' => $aturan, 'facebook' => $aturan, 'tiktok' => $aturan, 'twitter' => $aturan, 'linkedin' => $aturan],
            ['max' => ':attribute terlalu panjang.', 'not_regex' => ':attribute berisi karakter yang tidak diizinkan.'],
            ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn']);
        $r = function ($k) use ($request) { return trim((string) $request->input($k, '')); };
        $this->sp('sp_chc_member', 'upd_profile_socialmedia_one', [
            11 => $this->pfMe(),
            14 => $r('facebook'), 15 => $r('twitter'), 16 => $r('instagram'), 17 => $r('tiktok'), 18 => $r('linkedin'),
        ]);
        return redirect('myprofile/socialmedia')->with('ok', 'Media sosial disimpan.');
    }

    /* ===================== Riwayat & pelayanan (tahap 2, 4 Des 2026) =====================
       Menggantikan /myprofile (lama) + form ubah pendidikan/pekerjaan/keahlian/pelayanan/komisi.
       Prosedur sama dengan MyProfileController (ins_/upd_/del_profile_*_one). Tambahan: id baris dicek milik akun yang login. */

    /** Definisi tiap jenis: daftar, kolom id baris, master dropdown, kolom form, dan pemetaan parameter SP */
    private function rwJenis()
    {
        return [
            'education' => [
                'judul' => 'Pendidikan', 'ikon' => 'book', 'daftar' => 'sel_profile_education_all', 'idBaris' => 'id_member_education',
                'master' => ['sp_mst_education', 'id_education', 'nameeducation'], 'namaMaster' => 'nameeducation',
                'kolom' => [
                    ['id_education', 'Jenjang', 'select', true], ['nameuniversity', 'Nama sekolah / kampus', 'text', true],
                    ['noteuniversity', 'Jurusan / keterangan', 'text', false], ['yearfrom', 'Tahun masuk', 'tahun', false],
                    ['yearto', 'Tahun lulus', 'tahun', false], ['isoverseas', 'Di luar negeri', 'check', false],
                    ['iscurrentlyhere', 'Masih bersekolah di sini', 'check', false],
                ],
                'ins' => [11 => '@me', 12 => 'id_education', 14 => 'nameuniversity', 15 => 'noteuniversity', 16 => 'yearfrom', 17 => 'yearto', 18 => 'isoverseas', 19 => 'iscurrentlyhere'],
                'upd' => [11 => '@id', 12 => 'id_education', 14 => 'nameuniversity', 15 => 'noteuniversity', 16 => 'yearfrom', 17 => 'yearto', 18 => 'isoverseas', 19 => 'iscurrentlyhere'],
                'sub' => ['nameuniversity', 'noteuniversity'], 'dari' => 'yearfrom', 'sampai' => 'yearto',
            ],
            'occupation' => [
                'judul' => 'Pekerjaan', 'ikon' => 'building', 'daftar' => 'sel_profile_occupation_all', 'idBaris' => 'id_member_occupation',
                'master' => ['sp_mst_occupation', 'id_occupation', 'nameoccupation'], 'namaMaster' => 'nameoccupation',
                'kolom' => [
                    ['id_occupation', 'Bidang pekerjaan', 'select', true], ['namecompany', 'Nama perusahaan / instansi', 'text', false],
                    ['noteoccupation', 'Jabatan / keterangan', 'text', false], ['yearfrom', 'Tahun mulai', 'tahun', false],
                    ['yearto', 'Tahun selesai', 'tahun', false], ['iscurrentlyhere', 'Masih bekerja di sini', 'check', false],
                ],
                'ins' => [12 => '@me', 13 => 'id_occupation', 14 => 'namecompany', 15 => 'noteoccupation', 16 => 'yearfrom', 17 => 'yearto', 18 => 'iscurrentlyhere'],
                'upd' => [11 => '@id', 12 => 'id_occupation', 14 => 'namecompany', 15 => 'noteoccupation', 16 => 'yearfrom', 17 => 'yearto', 19 => '@db:notememberoccupation', 20 => 'iscurrentlyhere'],
                'sub' => ['namecompany', 'noteoccupation'], 'dari' => 'yearfrom', 'sampai' => 'yearto',
            ],
            'expertise' => [
                'judul' => 'Keahlian', 'ikon' => 'sparkles', 'daftar' => 'sel_profile_expertise_all', 'idBaris' => 'id_member_expertise',
                'master' => ['sp_mst_expertise', 'id_expertise', 'nameexpertise'], 'namaMaster' => 'nameexpertise',
                'kolom' => [['id_expertise', 'Keahlian', 'select', true], ['noteexpertise', 'Keterangan', 'text', false]],
                'ins' => [12 => '@me', 13 => 'id_expertise', 15 => 'noteexpertise'],
                'upd' => [11 => '@id', 12 => 'id_expertise', 14 => 'noteexpertise'],
                'sub' => ['noteexpertise'], 'dari' => null, 'sampai' => null,
            ],
            'ministry' => [
                'judul' => 'Pelayanan', 'ikon' => 'heart', 'daftar' => 'sel_profile_ministry_all', 'idBaris' => 'id_member_ministry',
                'master' => ['sp_mst_ministry', 'id_ministry', 'nameministry'], 'namaMaster' => 'nameministry',
                'kolom' => [
                    ['id_ministry', 'Bidang pelayanan', 'select', true], ['datein', 'Tahun mulai', 'tahun', false],
                    ['dateout', 'Tahun selesai', 'tahun', false], ['notememberministry', 'Keterangan', 'text', false],
                    ['iscurrentlyhere', 'Masih melayani', 'check', false],
                ],
                'ins' => [12 => '@me', 13 => 'id_ministry', 14 => 'datein', 15 => 'dateout', 16 => 'notememberministry', 17 => 'iscurrentlyhere'],
                'upd' => [11 => '@id', 13 => 'id_ministry', 14 => 'datein', 15 => 'dateout', 16 => 'notememberministry', 17 => 'iscurrentlyhere'],
                'sub' => ['notememberministry'], 'dari' => 'datein', 'sampai' => 'dateout',
            ],
            'commission' => [
                'judul' => 'Komisi', 'ikon' => 'users', 'daftar' => 'sel_profile_commission_all', 'idBaris' => 'id_member_commission',
                'master' => ['sp_mst_commission', 'id_commission', 'namecommission'], 'namaMaster' => 'namecommission',
                'kolom' => [
                    ['id_commission', 'Komisi', 'select', true], ['yearfrom', 'Tahun mulai', 'tahun', false],
                    ['yearto', 'Tahun selesai', 'tahun', false], ['notemembercommission', 'Keterangan', 'text', false],
                    ['iscurrentlyhere', 'Masih aktif', 'check', false],
                ],
                'ins' => [12 => '@me', 13 => 'id_commission', 14 => 'yearfrom', 15 => 'yearto', 16 => 'notemembercommission', 17 => 'iscurrentlyhere'],
                'upd' => [11 => '@id', 13 => 'id_commission', 14 => 'yearfrom', 15 => 'yearto', 16 => 'notemembercommission', 17 => 'iscurrentlyhere'],
                'sub' => ['notemembercommission'], 'dari' => 'yearfrom', 'sampai' => 'yearto',
            ],
        ];
    }

    private function rwDaftar(array $j)
    {
        try {
            $rows = $this->sp('sp_chc_member', $j['daftar'], [11 => $this->pfMe()]);
        } catch (\Throwable $e) {
            return [];
        }
        if (isset($rows[0]->message)) {
            return [];
        }
        // Buang baris kosong (SP kadang mengembalikan satu baris tanpa id bila belum ada data)
        return array_values(array_filter($rows, function ($r) use ($j) { return trim((string) ($r->{$j['idBaris']} ?? '')) !== ''; }));
    }

    /** GET /myprofile : daftar riwayat & pelayanan */
    public function riwayat()
    {
        $this->shareFoto();
        $bagian = [];
        foreach ($this->rwJenis() as $kode => $j) {
            $opsi = $this->pfOpsi($j['master'][0], $j['master'][1], $j['master'][2]);
            $item = [];
            foreach ($this->rwDaftar($j) as $r) {
                $nilai = [];
                foreach ($j['kolom'] as $k) {
                    $v = $this->pfNilai($r->{$k[0]} ?? '');
                    if ($k[2] === 'check') { $v = in_array(strtolower($v), ['1', 'y', 'yes', 'true'], true) ? '1' : '0'; }
                    if ($k[2] === 'tahun') { $v = preg_match('/^(\d{4})/', $v, $m) ? $m[1] : ''; }
                    $nilai[$k[0]] = $v;
                }
                $judul = $this->pfNilai($r->{$j['namaMaster']} ?? '');
                if ($judul === '') { $judul = $opsi[$nilai[$j['kolom'][0][0]]] ?? $j['judul']; }
                $sub = implode(' · ', array_filter(array_map(function ($c) use ($nilai, $r) { return $nilai[$c] ?? $this->pfNilai($r->$c ?? ''); }, $j['sub'])));
                $periode = '';
                if ($j['dari']) {
                    $a = $nilai[$j['dari']] ?? ''; $b = ($nilai['iscurrentlyhere'] ?? '0') === '1' ? 'sekarang' : ($nilai[$j['sampai']] ?? '');
                    $periode = trim($a . ($a !== '' || $b !== '' ? ' – ' : '') . $b, ' –');
                }
                $item[] = ['id' => (string) $r->{$j['idBaris']}, 'judul' => $judul, 'sub' => $sub, 'periode' => $periode, 'nilai' => $nilai];
            }
            $bagian[$kode] = ['judul' => $j['judul'], 'ikon' => $j['ikon'], 'kolom' => $j['kolom'], 'opsi' => $opsi, 'item' => $item];
        }
        return view('v2.riwayat', compact('bagian'));
    }

    /** Validasi + susun parameter SP dari form */
    private function rwParam(Request $request, array $j, array $peta, $idBaris = '', $baris = null)
    {
        $aturan = []; $nama = [];
        $thn = 'nullable|integer|between:1900,' . (date('Y') + 1);
        foreach ($j['kolom'] as $k) {
            $nama[$k[0]] = $k[1];
            if ($k[2] === 'select') $aturan[$k[0]] = ($k[3] ? 'required|' : 'nullable|') . $this->pfId();
            elseif ($k[2] === 'text') $aturan[$k[0]] = ($k[3] ? 'required|' : 'nullable|') . 'string|max:200';
            elseif ($k[2] === 'tahun') $aturan[$k[0]] = $thn;
        }
        $request->validate($aturan, [
            'required' => ':attribute wajib diisi.', 'max' => ':attribute terlalu panjang.', 'regex' => 'Pilihan :attribute tidak valid.',
            'integer' => ':attribute harus berupa tahun (4 angka).', 'between' => ':attribute tidak valid.',
        ], $nama);
        if ($j['dari'] && $request->filled([$j['dari'], $j['sampai']]) && (int) $request->input($j['sampai']) < (int) $request->input($j['dari'])) {
            return back()->withInput()->withErrors([$j['sampai'] => 'Tahun selesai tidak boleh lebih awal dari tahun mulai.']);
        }
        $p = [];
        foreach ($peta as $pos => $src) {
            if ($src === '@me') $p[$pos] = $this->pfMe();
            elseif ($src === '@id') $p[$pos] = $idBaris;
            elseif (strpos($src, '@db:') === 0) $p[$pos] = trim((string) ($baris->{substr($src, 4)} ?? ''));
            else {
                $jenis = collect($j['kolom'])->firstWhere(0, $src)[2] ?? 'text';
                $p[$pos] = $jenis === 'check' ? ($request->input($src) ? '1' : '0') : trim((string) $request->input($src, ''));
            }
        }
        return $p;
    }

    /** Cari baris milik akun yang login; null bila id bukan miliknya */
    private function rwMilikSaya(array $j, $id)
    {
        foreach ($this->rwDaftar($j) as $r) {
            if ((string) $r->{$j['idBaris']} === (string) $id) return $r;
        }
        return null;
    }

    /** POST /myprofile/{jenis}/add */
    public function riwayatTambah(Request $request, $jenis)
    {
        $j = $this->rwJenis()[$jenis] ?? abort(404);
        $p = $this->rwParam($request, $j, $j['ins']);
        if (!is_array($p)) return $p;
        $this->sp('sp_chc_member', 'ins_profile_' . $jenis . '_one', $p);
        return redirect('myprofile#' . $jenis)->with('ok', $j['judul'] . ' ditambahkan.');
    }

    /** POST /myprofile/{jenis} (dan myprofile/education/store) : simpan perubahan satu baris */
    public function riwayatUbah(Request $request, $jenis)
    {
        $j = $this->rwJenis()[$jenis] ?? abort(404);
        $id = (string) $request->input('id_baris', '');
        $baris = $this->rwMilikSaya($j, $id);
        if (!$baris) return redirect('myprofile#' . $jenis)->withErrors(['id_baris' => 'Data tidak ditemukan.']);
        $p = $this->rwParam($request, $j, $j['upd'], $id, $baris);
        if (!is_array($p)) return $p;
        $this->sp('sp_chc_member', 'upd_profile_' . $jenis . '_one', $p);
        return redirect('myprofile#' . $jenis)->with('ok', $j['judul'] . ' disimpan.');
    }

    /** POST /myprofile/riwayat/hapus  (jenis, id_baris) */
    public function riwayatHapus(Request $request)
    {
        $jenis = (string) $request->input('jenis', '');
        $j = $this->rwJenis()[$jenis] ?? abort(404);
        $id = (string) $request->input('id_baris', '');
        if (!$this->rwMilikSaya($j, $id)) return redirect('myprofile#' . $jenis)->withErrors(['id_baris' => 'Data tidak ditemukan.']);
        $this->sp('sp_chc_member', 'del_profile_' . $jenis . '_one', [11 => $id]);
        return redirect('myprofile#' . $jenis)->with('ok', $j['judul'] . ' dihapus.');
    }

    /* ===================== Detail jemaat & tamu (tampilan baru, 4 Des 2026) ===================== */

    /** GET /mymemberprofile/{id} : profil jemaat lain (hanya yang bersedia ditampilkan, atau diri sendiri) */
    public function jemaatDetail($id)
    {
        $id = (string) $id;
        if (!preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) abort(404);
        $me = $this->pfMe();
        if ($id !== (string) $me) {
            $boleh = false;
            try {
                foreach ($this->sp('sp_chc_member', 'search_default_isdisplayed', [11 => $me]) as $r) {
                    if ((string) ($r->id_member ?? $r->id ?? '') === $id) { $boleh = true; break; }
                }
            } catch (\Throwable $e) {
                $boleh = false;
            }
            if (!$boleh) return redirect('jemaat')->with('akses_ditolak', 'Profil jemaat ini tidak ditampilkan.');
        }
        $rows = $this->sp('sp_chc_member', 'sel_profile', [11 => $id]);
        if (isset($rows[0]->message)) return redirect('/logout_error');
        $p = $rows[0] ?? null;
        if (!$p) return redirect('jemaat')->with('akses_ditolak', 'Data jemaat tidak ditemukan.');
        $this->shareFoto();
        // Riwayat milik jemaat yang dilihat (halaman lama keliru menampilkan riwayat akun yang login)
        $ambil = function ($aksi) use ($id) {
            try { $r = $this->sp('sp_chc_member', $aksi, [11 => $id]); } catch (\Throwable $e) { return []; }
            return isset($r[0]->message) ? [] : $r;
        };
        $riwayat = [
            ['Pendidikan', 'book', $ambil('sel_profile_education_all'), 'id_member_education', ['nameeducation', 'nameuniversity'], ['yearfrom', 'yearto']],
            ['Pekerjaan', 'building', $ambil('sel_profile_occupation_all'), 'id_member_occupation', ['nameoccupation', 'namecompany'], ['yearfrom', 'yearto']],
            ['Keahlian', 'sparkles', $ambil('sel_profile_expertise_all'), 'id_member_expertise', ['nameexpertise', 'noteexpertise'], null],
            ['Pelayanan', 'heart', $ambil('sel_profile_ministry_all'), 'id_member_ministry', ['nameministry', 'notememberministry'], ['datein', 'dateout']],
            ['Komisi', 'users', $ambil('sel_profile_commission_all'), 'id_member_commission', ['namecommission', 'notemembercommission'], ['yearfrom', 'yearto']],
        ];
        $n = function ($k) use ($p) { return $this->pfNilai($p->$k ?? ''); };
        // Tampil/sembunyi data sesuai pilihan pemilik profil (4 Des 2026). Profil sendiri: semua tampil.
        $sendiri = $id === (string) $me;
        $tampil = $sendiri ? array_fill_keys(array_keys($this->tdDaftar()), true) : $this->tdMilik($id);
        if (!$tampil['riwayat']) $riwayat = [];
        $sos = [];
        $sosNama = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn'];
        if (array_filter(array_intersect_key($tampil, $sosNama))) {
            try { $sr = $this->sp('sp_chc_member', 'sel_profile_socialmedia_one', [11 => $id]); $sr = $sr[0] ?? null; } catch (\Throwable $e) { $sr = null; }
            if ($sr && !isset($sr->message)) {
                foreach ($sosNama as $k => $l) { $v = $this->pfNilai($sr->$k ?? ''); if ($tampil[$k] && $v !== '') $sos[$l] = $v; }
            }
        }
        return view('v2.jemaat_detail', compact('p', 'riwayat', 'n', 'tampil', 'sos', 'sendiri'));
    }

    /** GET /profile-guest/{id} : data satu tamu (butuh hak menu Tamu 11202 lewat middleware) */
    public function tamuDetail($id)
    {
        $id = (string) $id;
        if (!preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) abort(404);
        $rows = $this->sp('sp_chc_guest', 'sel_profile', [11 => $id]);
        if (isset($rows[0]->message)) return redirect('/logout_error');
        $g = $rows[0] ?? null;
        if (!$g) return redirect('guest')->with('akses_ditolak', 'Data tamu tidak ditemukan.');
        $desc = '';
        try {
            $d = $this->sp('sp_chc_guest', 'sel_profile_description_one', [11 => $id]);
            if (!isset($d[0]->message) && isset($d[0])) {
                foreach (get_object_vars($d[0]) as $k => $v) { if (stripos($k, 'desc') !== false) { $desc = $this->pfNilai($v); break; } }
            }
        } catch (\Throwable $e) {
            $desc = '';
        }
        $this->shareFoto();
        $n = function ($k) use ($g) { return $this->pfNilai($g->$k ?? ''); };
        return view('v2.tamu_detail', compact('g', 'id', 'desc', 'n'));
    }

    /* ---------- Ubah / hapus tamu (tampilan baru, 4 Des 2026). Prosedur sama dengan GuestController (upd_guest / del_guest). ---------- */
    private function tamuBaris($id)
    {
        if (!preg_match('/^[A-Za-z0-9_\-]{1,40}$/', (string) $id)) abort(404);
        $rows = $this->sp('sp_chc_guest', 'sel_profile', [11 => $id]);
        if (isset($rows[0]->message)) return false;
        return $rows[0] ?? null;
    }

    private function tamuKeterangan($id)
    {
        try {
            $d = $this->sp('sp_chc_guest', 'sel_profile_description_one', [11 => $id]);
            if (!isset($d[0]->message) && isset($d[0])) {
                foreach (get_object_vars($d[0]) as $k => $v) { if (stripos($k, 'desc') !== false) return $this->pfNilai($v); }
            }
        } catch (\Throwable $e) {
        }
        return '';
    }

    /** GET /edit-guest/{id} */
    public function tamuUbah($id)
    {
        $g = $this->tamuBaris($id);
        if ($g === false) return redirect('/logout_error');
        if (!$g) return redirect('guest')->with('akses_ditolak', 'Data tamu tidak ditemukan.');
        $this->shareFoto();
        $gereja = $this->pfOpsi('sp_mst_church', 'id_church', 'namechurch');
        $n = function ($k) use ($g) { return $this->pfNilai($g->$k ?? ''); };
        $desc = $this->tamuKeterangan($id);
        return view('v2.tamu_ubah', compact('g', 'id', 'gereja', 'n', 'desc'));
    }

    /** POST /edit-guest/{id} */
    public function tamuSimpan(Request $request, $id)
    {
        $g = $this->tamuBaris($id);
        if ($g === false) return redirect('/logout_error');
        if (!$g) return redirect('guest')->with('akses_ditolak', 'Data tamu tidak ditemukan.');
        $request->validate([
            'nameguest' => 'required|string|max:100', 'phone' => ['nullable', 'regex:/^\+?[0-9 ()\-]{6,30}$/'],
            'address' => 'nullable|string|max:200', 'noteguest' => 'nullable|string|max:200', 'id_church' => 'required|' . $this->pfId(),
        ], ['required' => ':attribute wajib diisi.', 'max' => ':attribute terlalu panjang.', 'phone.regex' => 'No. HP hanya boleh angka.', 'regex' => 'Pilihan :attribute tidak valid.'],
           ['nameguest' => 'Nama tamu', 'phone' => 'No. HP', 'address' => 'Alamat', 'noteguest' => 'Catatan', 'id_church' => 'Asal gereja']);
        $r = function ($k) use ($request) { return trim((string) $request->input($k, '')); };
        $this->sp('sp_chc_guest', 'upd_guest', [
            11 => $id, 12 => $r('id_church'), 13 => $r('nameguest'), 14 => preg_replace('/[^0-9+]/', '', $r('phone')), 15 => $r('address'), 16 => $r('noteguest'),
        ]);
        // Keterangan tamu (dulu halaman terpisah /profile-guest/self_desc) — simpan hanya bila berubah
        $ket = trim((string) $request->input('description', ''));
        if ($request->has('description') && $ket !== $this->tamuKeterangan($id)) {
            $this->sp('sp_chc_guest', 'upd_profile_description_one', [11 => $id, 12 => mb_substr($ket, 0, 2000)]);
        }
        return redirect('profile-guest/' . $id)->with('success', 'Data tamu disimpan.');
    }

    /** POST /edit-guest/{id}/hapus */
    public function tamuHapus($id)
    {
        $g = $this->tamuBaris($id);
        if ($g === false) return redirect('/logout_error');
        if ($g) $this->sp('sp_chc_guest', 'del_guest', [11 => $id]);
        return redirect('guest')->with('success', 'Data tamu dihapus.');
    }

    /** GET /berita/{id} : detail berita untuk semua jemaat (v2, 4 Des 2026). Dulu /news/detail/{id} dikunci akses master (11101) dan SQL disusun dari string. */
    public function beritaDetail($id)
    {
        $id = (string) $id;
        if (!preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $id)) abort(404);
        try { $rows = $this->sp('sp_sch_news', 'sel_one', [11 => $id]); } catch (\Throwable $e) { $rows = []; }
        if (isset($rows[0]->message)) return redirect('/logout_error');
        $b = $rows[0] ?? null;
        if (!$b || trim((string) ($b->title ?? '')) === '') return redirect('beranda')->with('akses_ditolak', 'Berita tidak ditemukan.');
        $this->shareFoto();
        return view('v2.berita', compact('b'));
    }

    /** GET /video : video panduan inChurch (v2, 4 Des 2026). Daftar diambil dari halaman lama; item contoh template (TAP & GO, Creditcard, DTH, TV) tidak dipakai. */
    public function video()
    {
        $this->shareFoto();
        $videos = [
            ['id' => 'etEM9ejbbms', 'judul' => 'Membership 1', 'grup' => 'Membership'],
            ['id' => '1Fj01wo1Qak', 'judul' => 'Membership 2', 'grup' => 'Membership'],
            ['id' => 'uCMcIvbW9e0', 'judul' => 'E-budget 1', 'grup' => 'E-budget'],
            ['id' => '5Goy9muhZzY', 'judul' => 'E-budget 2', 'grup' => 'E-budget'],
            ['id' => 'pycCE75DADM', 'judul' => 'E-budget 3', 'grup' => 'E-budget'],
            ['id' => 'jHhcWRE3Ywo', 'judul' => 'Self Service', 'grup' => 'Lainnya'],
        ];
        return view('v2.video', compact('videos'));
    }

    /* ===================== Privasi data profil (4 Des 2026, permintaan Sir Ivan) =====================
       Jemaat memilih data mana yang boleh dilihat jemaat lain di /mymemberprofile/{id}.
       Sementara disimpan di storage/app/v2_tampil_data.json (per id_member) sampai ada kolom di database. */
    private function tdDaftar()
    {
        return [
            'phone' => ['No. HP & tombol WhatsApp', true], 'email' => ['Email', true],
            'alamat' => ['Alamat, kota & peta', true], 'darah' => ['Golongan darah', true],
            'tentang' => ['Tentang saya', true], 'riwayat' => ['Pendidikan, pekerjaan & pelayanan', true],
            'instagram' => ['Instagram', false], 'facebook' => ['Facebook', false], 'tiktok' => ['TikTok', false],
            'twitter' => ['X (Twitter)', false], 'linkedin' => ['LinkedIn', false],
        ];
    }

    private function tdFile()
    {
        return storage_path('app/v2_tampil_data.json');
    }

    private function tdMilik($id)
    {
        $f = $this->tdFile();
        $semua = is_file($f) ? json_decode((string) @file_get_contents($f), true) : [];
        $s = (is_array($semua) && isset($semua[(string) $id]) && is_array($semua[(string) $id])) ? $semua[(string) $id] : [];
        $out = [];
        foreach ($this->tdDaftar() as $k => $x) { $out[$k] = array_key_exists($k, $s) ? (bool) $s[$k] : $x[1]; }
        return $out;
    }

    /** GET /myprofile/privasi */
    public function privasiData()
    {
        $this->shareFoto();
        $tampil = $this->tdMilik($this->pfMe());
        $daftar = $this->tdDaftar();
        return view('v2.privasi_data', compact('tampil', 'daftar'));
    }

    /** POST /myprofile/privasi */
    public function privasiDataSimpan(Request $request)
    {
        $me = (string) $this->pfMe();
        if ($me === '') return redirect('/logout_error');
        $baru = [];
        foreach ($this->tdDaftar() as $k => $x) { $baru[$k] = (string) $request->input('t_' . $k) === '1'; }
        $h = @fopen($this->tdFile(), 'c+');
        if (!$h) return redirect('myprofile/privasi')->with('gagal', 'Belum bisa menyimpan. Coba lagi nanti.');
        flock($h, LOCK_EX);
        $j = json_decode((string) stream_get_contents($h), true);
        if (!is_array($j)) $j = [];
        $j[$me] = $baru;
        ftruncate($h, 0); rewind($h); fwrite($h, json_encode($j)); fflush($h);
        flock($h, LOCK_UN); fclose($h);
        return redirect('myprofile/privasi')->with('ok', 'Pilihan privasi disimpan.');
    }
}
