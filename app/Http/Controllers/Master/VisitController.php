<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
// use Illuminate\Support\Facades\Cache;

class VisitController extends Controller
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

    public function getData(Request $request)
    {
        if($request->ajax())
        {
            $data = DB::select("CALL sp_mst_visstatus ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_visstatus.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_visstatus.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.visstatus.index');
    }

    public function searchStatus(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
             $browser = Session::get('browser');
            $ip = Session::get('ip'); 

            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_visstatus = DB::select("CALL sp_mst_visstatus ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_visstatus[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_visstatus){

                foreach ($serach_visstatus as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namevisstatus;
                    if ($item->thumbnail == "") {
                        $teks = explode(",", $teks);

                        foreach($teks as $t){
                            $kata = substr($t,0,1);
                            $thumbnail .= $kata." ";
                        }
                        if (isset($teks[0])) {
                            $thumb= substr($thumbnail,0,1);
                        }
                        if (isset($teks[1])) {
                            $thumb= substr($thumbnail,0,1);
                        }

                        $stat =  '';

                        if($item->isactivated == 1) { 
                            $stat = 'Active'; 
                        }

                    }else{
                        $thumb= '<img src="'.url($item->thumbnail).'" alt="">';
                    }


                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("visstatus/detail/".$item->id_visstatus).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namevisstatus.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notevisstatus.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0">'.$item->createddate .'</p>'.
                                            '<p class="size-12">';
                                            $output.=' Used '; 
                                            if($item->isused == 1) { 
                                                $output.=' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                            $output.=' Active ';
                                            if($item->isactivated == 1) { 
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                        $output.='</p></div>'.
                                    '</div>'.
                                '</a>'.
                            '</li>';
                }


                return Response($output);

           }
        }

    }

    public function searchPrivacy(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
             $browser = Session::get('browser');
            $ip = Session::get('ip'); 

            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_visprivacy = DB::select("CALL sp_mst_visprivacy ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_visprivacy[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_visprivacy){

                foreach ($serach_visprivacy as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namevisprivacy;
                    if ($item->thumbnail == "") {
                        $teks = explode(",", $teks);

                        foreach($teks as $t){
                            $kata = substr($t,0,1);
                            $thumbnail .= $kata." ";
                        }
                        if (isset($teks[0])) {
                            $thumb= substr($thumbnail,0,1);
                        }
                        if (isset($teks[1])) {
                            $thumb= substr($thumbnail,0,1);
                        }

                        $stat =  '';

                        if($item->isactivated == 1) { 
                            $stat = 'Active'; 
                        }

                    }else{
                        $thumb= '<img src="'.url($item->thumbnail).'" alt="">';
                    }


                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("visprivacy/detail/".$item->id_visprivacy).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namevisprivacy.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notevisprivacy.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0">'.$item->createddate .'</p>'.
                                            '<p class="size-12">';
                                            $output.=' Used '; 
                                            if($item->isused == 1) { 
                                                $output.=' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                            $output.=' Active ';
                                            if($item->isactivated == 1) { 
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                        $output.='</p></div>'.
                                    '</div>'.
                                '</a>'.
                            '</li>';
                }


                return Response($output);

           }
        }

    }

    public function searchPriority(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
             $browser = Session::get('browser');
            $ip = Session::get('ip'); 

            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_vispriority = DB::select("CALL sp_mst_vispriority ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_vispriority[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_vispriority){

                foreach ($serach_vispriority as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namevispriority;
                    if ($item->thumbnail == "") {
                        $teks = explode(",", $teks);

                        foreach($teks as $t){
                            $kata = substr($t,0,1);
                            $thumbnail .= $kata." ";
                        }
                        if (isset($teks[0])) {
                            $thumb= substr($thumbnail,0,1);
                        }
                        if (isset($teks[1])) {
                            $thumb= substr($thumbnail,0,1);
                        }

                        $stat =  '';

                        if($item->isactivated == 1) { 
                            $stat = 'Active'; 
                        }

                    }else{
                        $thumb= '<img src="'.url($item->thumbnail).'" alt="">';
                    }


                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("vispriority/detail/".$item->id_vispriority).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namevispriority.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notevispriority.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0">'.$item->createddate .'</p>'.
                                            '<p class="size-12">';
                                            $output.=' Used '; 
                                            if($item->isused == 1) { 
                                                $output.=' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                            $output.=' Active ';
                                            if($item->isactivated == 1) { 
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                        $output.='</p></div>'.
                                    '</div>'.
                                '</a>'.
                            '</li>';
                }


                return Response($output);

           }
        }

    }

    public function searchReason(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
             $browser = Session::get('browser');
            $ip = Session::get('ip'); 

            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_visreason = DB::select("CALL sp_mst_visreason ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_visreason[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_visreason){

                foreach ($serach_visreason as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namevisreason;
                    if ($item->thumbnail == "") {
                        $teks = explode(",", $teks);

                        foreach($teks as $t){
                            $kata = substr($t,0,1);
                            $thumbnail .= $kata." ";
                        }
                        if (isset($teks[0])) {
                            $thumb= substr($thumbnail,0,1);
                        }
                        if (isset($teks[1])) {
                            $thumb= substr($thumbnail,0,1);
                        }

                        $stat =  '';

                        if($item->isactivated == 1) { 
                            $stat = 'Active'; 
                        }

                    }else{
                        $thumb= '<img src="'.url($item->thumbnail).'" alt="">';
                    }


                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("visreason/detail/".$item->id_visreason).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namevisreason.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notevisreason.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0">'.$item->createddate .'</p>'.
                                            '<p class="size-12">';
                                            $output.=' Used '; 
                                            if($item->isused == 1) { 
                                                $output.=' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                            $output.=' Active ';
                                            if($item->isactivated == 1) { 
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                                            }else{
                                                $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                                            }
                                        $output.='</p></div>'.
                                    '</div>'.
                                '</a>'.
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
        $data = [
            'judul' => "Master visstatus",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
         $browser = Session::get('browser');
            $ip = Session::get('ip'); 

        // dd($temph1,$temph2,$temph3,$temph4,$id_user);
        // $temph1v = "$2y$10$HTO3UhnnbaFzpLDbb8PjMuZcP/UZ8vJqm5FeA9qH3McaaSWhy/Lzq";
        // $temph2v = "$2y$10$6y9bfwVowGN7fpc.ZXL1/.Xq/3nAuok0bVLyToI6jSu0g672whhOC";
        // $temph3v = "$2y$10$i.OfoVO0N3t.WJsAFvjn6uVOjmZ3DPfN00ZcJlBxKca.1POvH2hxe"; 
        // $temph1v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";
        // $temph4v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";


        // if ($temph1 == $temph1v) {
        //     # code...
        // }

        // echo('<br> '.$temph1);
        // echo('<br> '.$temph2);
        // echo('<br> '.$temph3); 
        // echo('<br> '.$temph4); 

        // $visstatus = DB::select("CALL sp_mst_visstatus ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $visstatus = DB::select("CALL sp_mst_visstatus ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_vispriority ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visreason = DB::select("CALL sp_mst_visreason ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_visstatus = DB::select("CALL sp_mst_visstatus ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_vispriority = DB::select("CALL sp_mst_vispriority ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_visreason = DB::select("CALL sp_mst_visreason ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($visstatus[0]->message) && isset($visprivacy[0]->message) && isset($vispriority[0]->message) && isset($visreason[0]->message) && isset($statistic_visprivacy[0]->message) && isset($statistic_visstatus[0]->message) && isset($statistic_vispriority[0]->message) && isset($statistic_visreason[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($visreason);
        return view('master.visit.index', compact('data','visstatus','visprivacy','vispriority','visreason','statistic_visprivacy','statistic_visstatus','statistic_visreason','statistic_vispriority'));
    }

    public function detailStatus($id)
    {
        $data = [
            'judul' => "Master visstatus",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
         $browser = Session::get('browser');
            $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $visstatus = DB::select("CALL sp_mst_visstatus ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $visstatus = DB::select("CALL sp_mst_visstatus ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($visstatus);
        if (isset($visstatus[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.visit.detailstatus', compact('data','visstatus'));
    }

    public function detailPrivacy($id)
    {
        $data = [
            'judul' => "Master visprivacy",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
         $browser = Session::get('browser');
            $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($visprivacy);
        if (isset($visprivacy[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.visit.detailprivacy', compact('data','visprivacy'));
    }

    public function detailPriority($id)
    {
        $data = [
            'judul' => "Master vispriority",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
         $browser = Session::get('browser');
            $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $vispriority = DB::select("CALL sp_mst_vispriority ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_vispriority ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($vispriority);
        if (isset($vispriority[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.visit.detailpriority', compact('data','vispriority'));
    }

    public function detailReason($id)
    {
        $data = [
            'judul' => "Master visreason",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
         $browser = Session::get('browser');
            $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $visreason = DB::select("CALL sp_mst_visreason ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $visreason = DB::select("CALL sp_mst_visreason ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($visreason);
        if (isset($visreason[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.visit.detailreason', compact('data','visreason'));
    }

    
}
