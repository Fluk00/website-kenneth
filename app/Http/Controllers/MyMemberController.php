<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redirect;

class MyMemberController extends Controller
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
        $this->middleware('auth:admin');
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

            $serach_member = "";
            // dd($request);

            if ($request->id_level) {
                $serach_member = DB::select("CALL sp_chc_member ('search_advance','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','$request->id_membertype','$request->id_gender','$request->id_blood','$request->id_level','$request->id_occupation','$request->id_expertise','','','','','','','','','','','','')");
                // dump($serach_member);
                // dd('okeeeeeeeeeeee');
            } else {
                $serach_member = DB::select("CALL sp_chc_member ('search_simple','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
                // dd("CEK");
            }
            // {{ $serach_member->links()->count() }}
            //dump($serach_member);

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

                        $stat =  '';
                    } else {
                        $thumb = '<img src="' . $item->photomember . '" alt="">';
                    }

                    $stat =  '';


                    $output .= '<li class="list-group-item">' .
                        '<a style="color: #212529" href="' . url("mymemberprofile/" . $item->id_member) . '">' .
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

                $output .= '<p style="display:none;" id = "hasilsearch" class="text-muted size-12">' . $item->totalrow . ' </p>';

                return Response($output);
            }
            // else {
            //     $output .= '<p style="display:none;" id = "hasilsearch" class="text-muted size-12">0</p>';

            //     return Response("");
            // }
        }
    }

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dd($temph1,$temph2,$temph3,$temph4,$ip,$browser);
        // $serach_member = DB::select("CALL sp_chc_member ('search_simple','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','andi','','','','','','','','','','','','','','','','','','')");
        // dd($serach_member);

        $data = DB::select("CALL sp_chc_member ('search_default_isdisplayed','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$id_member','','','','','','','','','','','','','','','','','','','') ");
        // dd($data);
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$id_member','','','','','','','','','','','','','','','','','','','')");
        $membertype = DB::select("CALL sp_mst_membertype ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $marriage = DB::select("CALL sp_mst_statusmarriage ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $occupation = DB::select("CALL sp_mst_occupation ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')  ");
        $expertise = DB::select("CALL sp_mst_expertise ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')  ");
        $blood = DB::select("CALL sp_mst_blood ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $level = DB::select("CALL sp_mst_level ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($data[0]->message) || isset($membertype[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($membertype);

        return view('mymember', compact('data', 'gender', 'membertype', 'level', 'occupation', 'expertise', 'blood'));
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

        $listedu = DB::select("CALL sp_mst_education ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','') ");
        $data = DB::select("CALL sp_chc_member ('sel_profile_education_one','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')  ");
        if (isset($listedu[0]->message) || isset($data[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($data); 
        $data = $data[0];

        return view('profile.edit_edu', compact('listedu', 'data'));
    }
}
