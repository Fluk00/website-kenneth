<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redirect;

class MemberPrintController extends Controller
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
    public function index($get_id)
    {
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');

        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // dump('cek param ' . $temph1);
        // dump('cek param ' . $temph2);
        // dump('cek param ' . $temph3);
        // dump('cek param ' . $temph4);
        // dump('cek param ' . $id_member);
        // dump('cek param ' . $ip);
        // dump('cek param ' . $browser);
        // dump('cek param ' . $request->id);
        // dd('FINISH-------');

        $profile = DB::select("CALL sp_chc_member ('sel_profile','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        $ministry = DB::select("CALL sp_chc_member ('sel_profile_ministry_all','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        $expertise = DB::select("CALL sp_chc_member ('sel_profile_expertise_all','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        $commission = DB::select("CALL sp_chc_member ('sel_profile_commission_all','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        $education = DB::select("CALL sp_chc_member ('sel_profile_education_all','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        $occupation = DB::select("CALL sp_chc_member ('sel_profile_occupation_all','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$get_id','','','','','','','','','','','','','','','','','','','') ");
        // dd($profile);

        // dump('cek param ' . $profile);
        // dump('cek param ' . $ministry);
        // dump('cek param ' . $expertise);
        // dump('cek param ' . $commission);
        // dd('finish');
        // dd($expertise);
        // dd($commission);
        // dd($ministry);
        // dd($education);
        // dd($occupation);




        return view('memberprint', compact('profile', 'expertise', 'commission', 'ministry', 'education', 'occupation'));
    }
}
