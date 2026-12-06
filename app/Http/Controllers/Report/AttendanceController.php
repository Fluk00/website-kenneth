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

class AttendanceController extends Controller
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
        $data = DB::select("CALL sp_global_highchart ('rep_visitation','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($data);

        return view('report.attendance.index', compact('data'));
    }
}
