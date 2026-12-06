<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redirect;

class GuestController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function __construct()
    {
        $this->middleware('auth:admin')->except(['publicentry', 'publicentrystore']);
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            return redirect('/login');
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */


    public function search(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');

            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;

            $search_guest = "";
            // dd($request);

            if ($request->advanced) {
                $search_guest = DB::select("CALL sp_chc_guest ('search_advance',?,?,?,?,?,?,?,'','','',?,?,?,?,'','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $request->organization, (string) $request->search, (string) $request->phone, (string) $request->address]);
            } else {
                $search_guest = DB::select("CALL sp_chc_guest ('search_simple',?,?,?,?,?,?,?,'','','','',?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $request->search]);
                // die($search_guest);
            }

            // Advanced search: jika SP search_advance belum memfilter dengan benar
            // (hasil tidak cocok dengan isian), saring sendiri dari hasil search_simple.
            if ($request->advanced && !isset($search_guest[0]->message)) {
                $f_name = trim((string) $request->search);
                $f_phone = trim((string) $request->phone);
                $f_addr = trim((string) $request->address);
                $cocok = function ($row) use ($f_name, $f_phone, $f_addr) {
                    $has = function ($hay, $needle) {
                        return $needle === '' || stripos((string) $hay, $needle) !== false;
                    };
                    return $has($row->nameguest ?? '', $f_name)
                        && $has($row->phone ?? '', $f_phone)
                        && $has($row->address ?? '', $f_addr);
                };
                $semua_cocok = true;
                foreach ($search_guest as $row) {
                    if (!$cocok($row)) { $semua_cocok = false; break; }
                }
                $f_org = trim((string) $request->organization);
                if (!$semua_cocok || $f_org !== '') {
                    $kunci = $f_name !== '' ? $f_name : ($f_phone !== '' ? $f_phone : $f_addr);
                    $kunci = addslashes($kunci);
                    $rows = DB::select("CALL sp_chc_guest ('search_simple',?,?,?,?,?,?,?,'','','','',?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $kunci]);
                    $search_guest = [];
                    if (!isset($rows[0]->message)) {
                        foreach ($rows as $row) {
                            if ($cocok($row)) { $search_guest[] = $row; }
                        }
                        // Filter organisasi: SP tidak mengembalikan kolom organisasi di daftar,
                        // jadi cek per guest lewat sel_profile (namechurch). Dibatasi 5000 data.
                        if ($f_org !== '') {
                            $hasil = [];
                            $dicek = 0;
                            foreach ($search_guest as $row) {
                                if ($dicek >= 5000) { break; }
                                $dicek++;
                                $idg = (int) ($row->id_guest ?? 0);
                                $prof = DB::select("CALL sp_chc_guest ('sel_profile',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $idg]);
                                $org = $prof[0]->namechurch ?? '';
                                if (stripos((string) $org, $f_org) !== false) { $hasil[] = $row; }
                            }
                            $search_guest = $hasil;
                        }
                    } else {
                        $search_guest = $rows;
                    }
                }
            }

            if (isset($search_guest[0]->message)) {
                return redirect('/logout_error');
            }

            $search_guest = $this->applyPhotoMap($search_guest);

            if ($search_guest) {
                // dump($search_guest);
                foreach ($search_guest as $key => $item) {
                    // dump($key . " => " . $item->nameguest);
                    $thumbnail = "";
                    $thumb = "";
                    $item_name = $item->nameguest ?? ($item->name ?? '');
                    $item_photo = $item->photoguest ?? ($item->photo ?? '');
                    $item_address = $item->address ?? ($item->addressguest ?? '');
                    $item_id = $item->id_guest ?? ($item->id ?? '');
                    $teks = $item_name;
                    // die('line 74');
                    if ($item_photo == "") {
                        $teks = explode(",", $teks);

                        foreach ($teks as $t) {
                            $kata = substr($t, 0, 1);
                            $thumbnail .= $kata . " ";
                        }
                        if (isset($teks[0])) {
                            $thumb = substr($thumbnail, 0, 1);
                        }
                        if (isset($teks[1])) {
                            $thumb = substr($thumbnail, 0, 1);
                        }

                        $stat =  '';
                    } else {
                        $thumb = '<img src="' . $item_photo . '" alt="">';
                    }

                    $stat =  '';


                    $output .= '<li class="list-group-item">' .
                        '<a style="color: #212529" href="' . url("profile-guest/" . $item_id) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item_name . '</p>' .
                        '<p class="text-muted size-12">' . $item_address . ' </p>' .
                        '</div>' .
                        '<div class="col-auto text-end">' .
                        '<p>' .
                        '<small class="text-muted size-12">Online <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span></small>' .
                        '</p>' .
                        '</div>' .
                        '</div>' .
                        '</a>' .
                        '</li>';
                }

                return Response($output);
            }
        }
    }

    public function searchabjad(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');

            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;


            $serach_member = DB::select("CALL sp_chc_guest ('sel_index',?,?,?,?,?,?,?,'','','','','','',?,?,'','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $request->abjad1, (string) $request->abjad2]);


            // dd($serach_member);
            if (isset($serach_member[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_member) {

                foreach ($serach_member as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->namemember;
                    if ($item->photomember == "") {
                        $teks = explode(",", $teks);

                        foreach ($teks as $t) {
                            $kata = substr($t, 0, 1);
                            $thumbnail .= $kata . " ";
                        }
                        if (isset($teks[0])) {
                            $thumb = substr($thumbnail, 0, 1);
                        }
                        if (isset($teks[1])) {
                            $thumb = substr($thumbnail, 0, 1);
                        }

                        $stat = '';
                    } else {
                        $thumb = '<img src="' . $item->photomember . '" alt="">';
                    }

                    $stat = '';


                    $output .= '<li class="list-group-item">' .
                        '<a style="color: #212529" href="' . url("profile/" . $item->id_member) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->namemember . '</p>' .
                        '<p class="text-muted size-12">' . $item->address . ' </p>' .
                        '</div>' .
                        '<div class="col-auto text-end">' .
                        '<p>' .
                        '<small class="text-muted size-12">Online <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span></small>' .
                        '</p>' .
                        '</div>' .
                        '</div>' .
                        '</a>' .
                        '</li>';
                }


                return Response($output);
            }
        }
    }

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($temph1,$temph2,$temph3,$temph4,$ip,$browser);
        // $serach_member = DB::select("CALL sp_chc_guest ('search_simple','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','andi','','','','','','','','','','','','','','','','','','')");
        // dd($serach_member);

        $data = DB::select("CALL sp_chc_guest ('search_default_isdisplayed',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_user]);
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown_search',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_user]);
        $membertype = DB::select("CALL sp_mst_membertype ('sel_all_dropdown_search',?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user]);
        // $marriage = DB::select("CALL sp_mst_statusmarriage ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $occupation = DB::select("CALL sp_mst_occupation ('sel_all_dropdown_search',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $expertise = DB::select("CALL sp_mst_expertise ('sel_all_dropdown_search',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $blood = DB::select("CALL sp_mst_blood ('sel_all_dropdown_search',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $level = DB::select("CALL sp_mst_level ('sel_all_dropdown_search',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $team = DB::select("CALL sp_chc_member ('search_default_isdisplayed',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $sel_ab = DB::select("CALL sp_chc_guest ('sel_index_ab',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        $bodymember = true;
        $organizations = DB::select("CALL sp_mst_church ('sel_all_dropdown',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

        if (isset($data[0]->message) || isset($team[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($sel_ab);

        return view('guest', compact('data', 'gender', 'membertype', 'level', 'occupation', 'expertise', 'blood', 'team', 'sel_ab', 'bodymember', 'organizations',));
    }

    public function guest($id_guest)
    {
        // dd('ya');

        // dd(Auth::guard('admin')->user()->id_member);
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($temph1, $temph2, $temph3, $temph4, $ip, $browser);
        // dd($id_guest);

        $data = DB::select("CALL sp_chc_guest ('sel_profile',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest]);

        // $organizations = DB::select("CALL sp_mst_church ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($id_guest);

        $data = $this->applyPhotoMap($data);

        return view('profile-guest', compact('data'));
    }

    public function guestview($id_guest)
    {
        // dd(Auth::guard('admin')->user()->id_member);


        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($temph1, $temph2, $temph3, $temph4, $ip, $browser);

        $data = DB::select("CALL sp_chc_guest ('sel_profile',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest]);
        $organizations = DB::select("CALL sp_mst_church ('sel_all_dropdown',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);
        // if (isset($data[0]->message)) {
        //     return redirect('/logout_error');
        // }
        // $data = $data[0];
        // dd($data);
        // dd($organizations);
        return view('edit-guest', compact('organizations', 'data'));
    }

    public function gueststore(Request $request)
    {
        $get_id = Crypt::decrypt($request->get_id);

        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($id_member, $temph1, $temph2, $temph3, $temph4, $ip, $browser);
        // dd('cek param ' . $request->namechurch);
        // dump('cek param ' . $request->nameguest);
        // dump('cek param ' . $request->phone);
        // dump('cek param ' . $request->address);
        // dd('cek param ' . $request->noteguest);

        $data = DB::select("CALL sp_chc_guest ('upd_guest',?,?,?,?,?,?,?,'','','',?,?,?,?,?,?,'','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $get_id, (string) $request->namechurch, (string) $request->nameguest, (string) $request->phone, (string) $request->address, (string) $request->noteguest]);
        // dd($data);
        // $data = DB::select("CALL sp_chc_guest ('upd_guest','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_guest','','','','','','','','','','','','','','','','','','','')");
        // dump('cek param ' . $get_id);
        // dump('cek param ' . $request->namechurch);
        // dump('cek param ' . $request->nameguest);
        // dump('cek param ' . $request->phone);
        // dump('cek param ' . $request->address);
        // dd('cek param ' . $request->noteguest);

        // dd($request->$id_user);
        return redirect('profile-guest/' . $get_id)->with(['success' => 'Data berhasil diubah!']);
    }

    public function guestdelete($id_guest)
    {

        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($id_member, $temph1, $temph2, $temph3, $temph4, $ip, $browser);

        $data = DB::select("CALL sp_chc_guest ('del_guest',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $id_guest]);

        return redirect('guest')->with(['success' => 'Data berhasil dihapus!']);
    }


    public function education_detail($id)
    {
        $id = Crypt::decrypt($id);
        // dd(Auth::guard('admin')->user()->id_member);
        // $slide = DB::select("CALL sp_landing ('sel_slideshow','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // $aniv = DB::select("CALL sp_landing ('sel_anniversary','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // $birthday = DB::select("CALL sp_landing ('sel_birthday','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // $news = DB::select("CALL sp_landing ('sel_news','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // $offering = DB::select("CALL sp_landing ('sel_offering','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // $events = DB::select("CALL sp_landing ('sel_events','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        $listedu = DB::select("CALL sp_mst_education ('sel_all_dropdown',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser]);
        $data = DB::select("CALL sp_chc_guest ('sel_profile_education_one',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $id]);
        if (isset($listedu[0]->message) || isset($data[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($data); 
        $data = $data[0];

        return view('profile.edit_edu', compact('listedu', 'data'));
    }

    // ---- Foto guest (SP belum menyimpan foto): peta id_guest => path foto ----
    private function photoMapFile()
    {
        return public_path('img/profile/guest_photos.json');
    }

    private function photoMapLoad()
    {
        $f = $this->photoMapFile();
        if (!is_file($f)) {
            return [];
        }
        $j = json_decode(@file_get_contents($f), true);
        return is_array($j) ? $j : [];
    }

    private function photoMapSet($id_guest, $path)
    {
        $map = $this->photoMapLoad();
        $map[(string) $id_guest] = $path;
        @file_put_contents($this->photoMapFile(), json_encode($map), LOCK_EX);
    }

    private function applyPhotoMap($rows)
    {
        $map = $this->photoMapLoad();
        if (!$map || !is_array($rows)) {
            return $rows;
        }
        foreach ($rows as $r) {
            if (isset($r->id_guest) && isset($map[(string) $r->id_guest])) {
                $r->photoguest = $map[(string) $r->id_guest];
            }
        }
        return $rows;
    }

    // QR CODE - GUEST ENTRY (simple form + upload picture)
    public function guestentry()
    {
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        $organizations = DB::select("CALL sp_mst_church ('sel_all_dropdown',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

        return view('guest-entry', compact('organizations'));
    }

    public function guestentrystore(Request $request)
    {
        $request->validate([
            'guestname' => 'required|max:100',
            'mobile'    => 'required|max:30',
            'photo'     => 'nullable|image|max:5120',
        ], [
            'guestname.required' => 'Guest name wajib diisi.',
            'mobile.required'    => 'Mobile phone wajib diisi.',
            'photo.image'        => 'File harus berupa gambar.',
            'photo.max'          => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $id_member = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        $photo = '';
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $ext = strtolower($request->file('photo')->getClientOriginalExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $ext = 'jpg';
            }
            $name = 'guest_' . uniqid() . '.' . $ext;
            $request->file('photo')->move(public_path('img/profile'), $name);
            $photo = 'public/img/profile/' . $name;
        }

        $org = (int) $request->id_organization;
        $nm = addslashes($request->guestname);
        $hp = addslashes($request->mobile);
        $ad = addslashes((string) $request->address);
        $rm = addslashes((string) $request->remark);
        $ph = addslashes($photo);

        DB::select("CALL sp_chc_guest ('ins_guest',?,?,?,?,?,?,?,'','','',?,?,?,?,?,?,'','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $org, (string) $nm, (string) $hp, (string) $ad, (string) $rm, (string) $ph]);

        // SP ins_guest belum menyimpan foto: cari id guest yang baru dibuat lalu catat foto-nya.
        if ($photo !== '') {
            $kunci = addslashes($request->mobile);
            $baru = DB::select("CALL sp_chc_guest ('search_simple',?,?,?,?,?,?,?,'','','','',?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $kunci]);
            $id_baru = 0;
            foreach ($baru as $row) {
                if (isset($row->id_guest)
                    && strcasecmp(trim((string) ($row->nameguest ?? '')), trim((string) $request->guestname)) === 0
                    && (int) $row->id_guest > $id_baru) {
                    $id_baru = (int) $row->id_guest;
                }
            }
            if ($id_baru > 0) {
                $this->photoMapSet($id_baru, $photo);
            }
        }

        return redirect('guest-entry')->with(['success' => 'Terima kasih, data guest berhasil disimpan!']);
    }

    // ============================================================
    // GUEST ENTRY PUBLIK (tanpa login) - untuk QR code
    // Memakai akun layanan khusus (id member di bawah). Route dibatasi throttle.
    // ============================================================
    const GUEST_ENTRY_MEMBER_ID = 164;

    private function publicCtx(Request $request)
    {
        return \Cache::remember('guest_entry_ctx_v1', 6 * 3600, function () use ($request) {
            $user = DB::table('chc_member')->where('id_member', self::GUEST_ENTRY_MEMBER_ID)->first();
            if (!$user) {
                abort(503, 'Akun layanan guest entry belum tersedia.');
            }
            $version = collect(DB::select("CALL sp_login ('sel_version','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')"))->first();
            $t1 = \Hash::make($version->valueversion);
            $t2 = \Hash::make($user->id_member);
            $t3 = \Hash::make($user->username);
            $t4 = \Hash::make($user->password);
            DB::select("CALL sp_login ('set_login',?,?,?,?,?,'','','','','',?,?,'','','','','','','','','','','','','','','','','','')", [(string) $t1, (string) $t2, (string) $t3, (string) $t4, (string) $user->id_member, (string) $user->username, (string) $version->valueversion]);
            return ['t1' => $t1, 't2' => $t2, 't3' => $t3, 't4' => $t4, 'id' => $user->id_member];
        });
    }

    public function publicentry(Request $request)
    {
        $c = $this->publicCtx($request);
        $ip = addslashes($request->ip());
        $browser = addslashes((string) $request->userAgent());
        $organizations = DB::select("CALL sp_mst_church ('sel_all_dropdown',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $c['t1'], (string) $c['t2'], (string) $c['t3'], (string) $c['t4'], (string) $c['id'], (string) $ip, (string) $browser]);
        $formAction = url('guest-form');
        $public = true;
        $ts = encrypt(time()); // penanda waktu form dibuka (cek kecepatan isi)
        return view('guest-entry-public', compact('organizations', 'formAction', 'ts'));
    }

    public function publicentrystore(Request $request)
    {
        // Honeypot: kolom "website" disembunyikan; bot biasanya mengisinya.
        if ($request->filled('website')) {
            return redirect('guest-form')->with(['success' => 'Terima kasih, data guest berhasil disimpan!']);
        }

        // Cek waktu isi form: terlalu cepat (<3 detik) atau terlalu lama (>2 jam) dianggap bot/kedaluwarsa.
        try {
            $opened = (int) decrypt((string) $request->input('ts'));
        } catch (\Exception $e) {
            $opened = 0;
        }
        $elapsed = time() - $opened;
        if ($opened === 0 || $elapsed < 3 || $elapsed > 7200) {
            return redirect('guest-form')->withErrors(['guestname' => 'Formulir kedaluwarsa atau terlalu cepat dikirim. Silakan isi ulang.'])->withInput();
        }
        // Batas harian per IP (cadangan di luar throttle route).
        $capKey = 'guestform:' . date('Ymd') . ':' . $request->ip();
        \Illuminate\Support\Facades\Cache::add($capKey, 0, 86400);
        if (\Illuminate\Support\Facades\Cache::increment($capKey) > 30) {
            return redirect('guest-form')->withErrors(['guestname' => 'Terlalu banyak kiriman dari jaringan ini hari ini. Coba lagi besok.']);
        }

        $request->validate([
            'guestname' => 'required|max:100',
            'mobile'    => 'required|max:30',
            'address'   => 'nullable|max:255',
            'remark'    => 'nullable|max:255',
            'photo'     => 'nullable|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ], [
            'guestname.required' => 'Guest name wajib diisi.',
            'mobile.required'    => 'Mobile phone wajib diisi.',
            'photo.mimes'        => 'File harus berupa gambar (jpg, png, gif, webp).',
            'photo.max'          => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $c = $this->publicCtx($request);
        $ip = addslashes($request->ip());
        $browser = addslashes((string) $request->userAgent());

        $photo = '';
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $ext = strtolower($request->file('photo')->getClientOriginalExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $ext = 'jpg';
            }
            $name = 'guest_' . uniqid() . '.' . $ext;
            $request->file('photo')->move(public_path('img/profile'), $name);
            $photo = 'public/img/profile/' . $name;
        }

        $org = (int) $request->id_organization;
        $nm = addslashes($request->guestname);
        $hp = addslashes($request->mobile);
        $ad = addslashes((string) $request->address);
        $rm = addslashes((string) $request->remark);
        $ph = addslashes($photo);

        DB::select("CALL sp_chc_guest ('ins_guest',?,?,?,?,?,?,?,'','','',?,?,?,?,?,?,'','','','','','','','','','','','','','')", [(string) $c['t1'], (string) $c['t2'], (string) $c['t3'], (string) $c['t4'], (string) $c['id'], (string) $ip, (string) $browser, (string) $org, (string) $nm, (string) $hp, (string) $ad, (string) $rm, (string) $ph]);

        if ($photo !== '') {
            $kunci = addslashes($request->mobile);
            $baru = DB::select("CALL sp_chc_guest ('search_simple',?,?,?,?,?,?,?,'','','','',?,'','','','','','','','','','','','','','','','','','')", [(string) $c['t1'], (string) $c['t2'], (string) $c['t3'], (string) $c['t4'], (string) $c['id'], (string) $ip, (string) $browser, (string) $kunci]);
            $id_baru = 0;
            foreach ($baru as $row) {
                if (isset($row->id_guest)
                    && strcasecmp(trim((string) ($row->nameguest ?? '')), trim((string) $request->guestname)) === 0
                    && (int) $row->id_guest > $id_baru) {
                    $id_baru = (int) $row->id_guest;
                }
            }
            if ($id_baru > 0) {
                $this->photoMapSet($id_baru, $photo);
            }
        }

        return redirect('guest-form')->with(['success' => 'Terima kasih, data guest berhasil disimpan!']);
    }

    public function guestadd(Request $request)
    {
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        $guest = DB::select("CALL sp_chc_guest ('ins_guest',?,?,?,?,?,?,?,'','','',?,?,?,?,?,'','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_member, (string) $ip, (string) $browser, (string) $request->id_organization, (string) $request->guestname, (string) $request->mobile, (string) $request->address, (string) $request->remark]);

        return redirect('guest/#pageguest')->with(['success' => 'Data berhasil ditambah!']);
    }

    // ---- SELF DESCRIPTION (Guest) ----
    public function selfdesc($id_guest)
    {
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // header (nama, foto, telepon)
        $data = DB::select("CALL sp_chc_guest ('sel_profile',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest]);
        // isi description
        $desc = DB::select("CALL sp_chc_guest ('sel_profile_description_one',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest]);

        if (isset($desc[0]->message)) {
            return redirect('/logout_error');
        }

        $data = $this->applyPhotoMap($data);

        return view('profile-guest-selfdesc', compact('data', 'desc', 'id_guest'));
    }

    public function selfdescstore(Request $request, $id_guest)
    {
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        $text = addslashes($request->description);

        DB::select("CALL sp_chc_guest ('upd_profile_description_one',?,?,?,?,?,?,?,'','','',?,?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest, (string) $text]);

        return redirect('profile-guest/' . $id_guest)->with(['success' => 'Data berhasil diubah!']);
    }

    public function selfdescdelete($id_guest)
    {
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        DB::select("CALL sp_chc_guest ('del_profile_description_one',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_guest]);

        return redirect('profile-guest/' . $id_guest)->with(['success' => 'Data berhasil dihapus!']);
    }
}
