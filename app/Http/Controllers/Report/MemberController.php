<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Carbon\Carbon;
use Session;
// use Illuminate\Support\Facades\Cache;

class MemberController extends Controller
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
        if (!Auth::guard('admin')->check()) {
    		return redirect('/login');
    	}
    }

    public function index()
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4'); 
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd(Auth::guard('admin')->user()->id_member);
        // $data = DB::select("CALL sp_global_highchart ('rep_visitation','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        
        //INI UNTUK TABULAR
        $data = DB::select("CALL sp_rep_member ('rep_visitation','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        //dd($data);
        
        //INI UNTUK PIE BY GENDER
        $data_by_gender = DB::select("CALL sp_rep_member ('sel_by_gender','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump($data_by_gender);
        
        return view('report.member.index', compact('data','data_by_gender'));
    }
}
