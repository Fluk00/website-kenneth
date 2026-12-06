<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;

class MemberCoordinateController extends Controller
{
    public function index()
    {
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');

        $result = DB::select("CALL sp_chc_member ('sel_marker','$temph1','$temph2','$temph3','$temph4','$id_member','','','','','','','','','','','','','','','','','','','','','','','','','')");

        return view('membercoordinate')->with(['users' => $result]);
    }

    /*
    public function locateMembers()
    {
        $id_member = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');

        $result = DB::select("CALL sp_chc_member ('sel_marker','$temph1','$temph2','$temph3','$temph4','$id_member','','','','','','','','','','','','','','','','','','','','','','','','','')");

        return $result?? 'not found';
    }
    */
}