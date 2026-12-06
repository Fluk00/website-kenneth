<?php

namespace App\Http\Controllers\Schedules\Visit;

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

class RequestController extends Controller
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
            $data = DB::select("CALL sp_vis_request ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_request.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_request.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('schedules.visit.request.index');
    }

    public function filter(Request $request){
        // dd("ok");
        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4'); 
            $browser = Session::get('browser');
            $ip = Session::get('ip');


            $sp = "sp_mst_".$request->filter;
            $sel = "sel_statistic_".$request->data;

            if ($request->data == "inactived") {
                $sel = "sel_statistic_".substr($request->data,0, -1);
            }
            


            $name = "name".$request->filter;
            $id = "id_".$request->filter;
            $note = "note".$request->filter;
            // $name = "name".$request->filter;

            if($request->filter == 'verse'){
                $sp = "sp_chc_".$request->filter;  
                $name = $request->filter;
                $id = "id_".$request->filter;
                $note = $request->filter."content";              
            }

            if($request->filter == 'marriage'){
                $sp = "sp_mst_status".$request->filter;  
                $name = "namestatus".$request->filter;
                $id = "id_status".$request->filter;
                $note = "notestatus".$request->filter;             
            }

            if($request->filter == 'family'){
                $sp = "sp_mst_status".$request->filter;  
                $name = "namestatus".$request->filter;
                $id = "id_status".$request->filter;
                $note = "notestatus".$request->filter;             
            }
            $output="";
            // echo($sp);
            $id_user = Auth::guard('admin')->user()->id_member;
            $filter = DB::select("CALL ".$sp." ('$sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
            if (isset($filter[0]->message)) {
                return redirect('/logout_error');
            }

            //     echo $sel;
            // echo $sp;
            if($filter){
                foreach ($filter as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->$name;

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
                                '<a href="'. url($request->filter."/detail/".$item->$id).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->$name.'</p>'.
                                            '<p class="text-muted size-12">'.$item->$note.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0 size-12">'.$item->createddate .'</p>'.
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

                // response()->json(['result' => $output, 'filter' => $request->filter]);
                return Response($output);

           }
        }

    }

    public function search(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4'); 
            $browser = Session::get('browser');
            $ip = Session::get('ip');
            // dd("masuk");
            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_request = DB::select("CALL sp_vis_request ('search_request','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_request[0]->message)) {
                return redirect('/logout_error');
            }

            // dd($serach_request);

            if($serach_request){

                foreach ($serach_request as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namerequest;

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
                                '<a href="'. url("visit/request/detail/".$item->id_request).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                                '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                    '<img src="assets/img/company4.jpg" alt="">'.
                                                '</div>'.
                                            '</div>'.
                                        '<div class="col col-8 align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'. $item->namevisreason .' : ' .$item->namerequest.'</p>'.
                                            '<p class="text-muted size-12"><strong>Requestor:</strong> '. $item->namevisitee .' <br> <strong> Visitee:</strong> '.$item->namevisitee .' <strong>Phone:</strong> '.$item->visiteephonesvisit .' <strong>Address:</strong> '.$item->visiteeaddressvisit .' <strong>Preferable Date:</strong> '.$item->datepreferable .'</p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0 size-12">'.$item->createddate .'</p>'.
                                            '<p class="size-12">';
                                            
                                            // '@if($item->isactivated == 1) '.
                                            // '<span class="badge bg-success fw-light">Reported</span> '.
                                            // '@else'.
                                            // '<span class="badge bg-success fw-light"></span>'.
                                            // '@endif'.
                                            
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
            'judul' => "Master request",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        // dd($ip); 
        // dd($filter = DB::select("CALL sp_mst_sector ('sel_statistic_active','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')"));

        // dd($temph1,$temph2,$temph3,$temph4,$id_user);
        // $temph1v = "$2y$10$HTO3UhnnbaFzpLDbb8PjMuZcP/UZ8vJqm5FeA9qH3McaaSWhy/Lzq";
        // $temph2v = "$2y$10$6y9bfwVowGN7fpc.ZXL1/.Xq/3nAuok0bVLyToI6jSu0g672whhOC";
        // $temph3v = "$2y$10$i.OfoVO0N3t.WJsAFvjn6uVOjmZ3DPfN00ZcJlBxKca.1POvH2hxe"; 
        // $temph1v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";
        // $temph4v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";


        // if ($temph1 == $temph1v) {
        //     # code...
        // }

        // $request = DB::select("CALL sp_vis_request ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $request = DB::select("CALL sp_vis_request ('sel_all_request','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $schedule = DB::select("CALL sp_vis_request ('sel_all_schedule','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $summary = DB::select("CALL sp_vis_request ('sel_all_summary','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $report = DB::select("CALL sp_vis_request ('sel_all_report','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $cancel = DB::select("CALL sp_vis_request ('sel_all_cancel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_request = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_schedule = DB::select("CALL sp_vis_request ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_summary = DB::select("CALL sp_mst_pooling ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_report = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($request[0]->message) && isset($schedule[0]->message) && isset($summary[0]->message) && isset($report[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_request[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($request);
        return view('schedules.visit.request.index', compact('data','request','schedule','summary','report','statistic_request','statistic_schedule','statistic_summary','statistic_report','cancel'));
    }

    public function add()
    {
        $data = [
            'judul' => "Master devotional",
        ];
        // dd(Auth::guard('admin')->user());
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visreason = DB::select("CALL sp_mst_visreason ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_vispriority ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($visprivacy);
        return view('schedules.visit.request.add', compact('data','visprivacy','visreason','city','gender','vispriority'));
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namerequest'   => 'required',
        //     'noterequest' => 'required',
        //     'prefixrequest' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $id_user = Auth::guard('admin')->user()->id_member;
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 

        // dd($request);
        // dd($temph1,$temph2,$temph3,$temph4,$id_user,$browser,$ip);
        $date = date('Ymd')."";
        $second = date('his').".";
        $picturelink = "";

        if ($request->picture != null) 
        {
            // dd("sini");
            $folderPath     = public_path('/img/visitation/');
            $image_parts    = explode(";base64,", $request->picture);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type     = $image_type_aux[1];
            $image_base64   = base64_decode($image_parts[1]);
            $id_member = Auth::guard('admin')->user()->id_member;
     
            $imageName = $date.$second.uniqid() . '.png';
     
            $imageFullPath = $folderPath.$imageName;
     
            file_put_contents($imageFullPath, $image_base64);

            // $picturelink = "/public/img/visitation".'/'.$imageName;
            $picturelink = $imageName;
        }

        // if ($request->file("file") != null) 
        // {
        //     $file = $request->file("file");
        //     // $imageName = $date.$second.$file->getClientOriginalName(); 
        //     $tgl = date("Y-m-d");
        //     $nnn = substr($file->getClientOriginalName(), 0,3)."_";
        //     $age = $request->usia."_";
        //     $file_ext = $file->getClientOriginalExtension();
        //     $file_size = $file->getSize();
        //     $imageName = $nnn.$age.$date.$second.$file_ext;
        //     // dd($imageName);
        //     $status = "berhasil";
        //     $pesan = "Data berhasil di simpan";

            
        //     if ($file->move('assets/img/visitation/',$imageName)) {
        //         $lokasi = "assets/img/visitation/";
        //         $picturelink = $imageName;
        //     }else {
        //         $status = "error";
        //         $pesan = "Data gagal di simpan";
        //     }
        //     // dd($imageName);

        // // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
        // // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        // }
        // dd($request);

        DB::select("CALL sp_vis_request ('ins_request','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','999','$request->id_visreason','$request->id_vispriority','$request->id_visprivacy','$request->id_city','$request->id_gender','$request->waktukunjungan','$request->namevisitee','$request->nameanggota','$request->usia','$request->telp','$picturelink','$request->catatan','$request->actualaddress','$request->latitude','$request->longitude','$request->actualzip','$request->actualremarktoreachlocation')");
        // DB::select("CALL sp_vis_request ('ins_request','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','999','$request->id_visreason','2','$request->id_visreason','$request->id_city','HC','HC','$request->actualaddress','$request->latitude','$request->longitude','$request->waktukunjungan','$request->actualremarktoreachlocation','','','','','','')");

        if (isset($request[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/visit/request')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function change_picture($id)
    {
        $id_member = Auth::guard('admin')->user()->id_member;
        
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4'); 
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        $data = DB::select("CALL sp_vis_request ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // $data = DB::select("CALL sp_chc_member ('sel_profile_selfdescription_one','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $education = DB::select("CALL sp_chc_member ('sel_profile_edu_one','$temph1','$temph2','$temph3','$temph4','$id_member','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')  ");
        if (isset($data[0]->message)) {
            return redirect('/logout_error');
        } 
        $data = $data[0];
        // dd($data); 

        return view('schedules.visit.request.change_picture', compact('data'));
    }

    public function picturestore(Request $request)
    {
        // dd(url('/images/profile/'));
        $folderPath     = public_path('/images/profile/');
        $image_parts    = explode(";base64,", $request->image);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type     = $image_type_aux[1];
        $image_base64   = base64_decode($image_parts[1]);
        $id_member = Auth::guard('admin')->user()->id_member;
 
        $imageName = uniqid() . '.png';
 
        $imageFullPath = $folderPath.$imageName;
 
        file_put_contents($imageFullPath, $image_base64);

        $urlimg = url("/public/img/visitation").'/'.$imageName;

        // dd($urlimg);

        $saveimg = collect(DB::select('CALL sp_chc_member2 (?, "", "", "", "", "", "", "", "", "", "", ?, ?, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "")',[
                        'upd_picture',
                        $id_member,
                        $urlimg
                    ]))->first();
     
        return response()->json([
                    'success' => $saveimg->success,
                    'message' => $saveimg->message
                ]);
    }

    

    public function edit($id)
    {
        $data = [
            'judul' => "Master request",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $request = DB::select("CALL sp_vis_request ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $request = DB::select("CALL sp_vis_request ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dump($request);
        $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visreason = DB::select("CALL sp_mst_visreason ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_vispriority ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump($request);
        if (isset($request[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.visit.request.edit', compact('data','request','city','gender','visprivacy','visreason','vispriority'));
    }

    public function followup(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $id_user = Auth::guard('admin')->user()->id_member;
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 

        $date = date('Ymd')."_";
        $second = date('his');
        $picturelink = "";

        // dd($request);
        if($request->iscanceled == "on"){
            // echo "Ini Cancel";
            DB::select("CALL sp_vis_request ('upd_request_folup_cancelyes','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_request','','','','','','','','','$request->noterejection','','','','','','','','','','')");
        }else{
            // echo "Bukan cancel";
            DB::select("CALL sp_vis_request ('upd_request_folup_cancelno','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_request','$request->id_visprivacy','$request->visiteescheduledate','$request->visiteescheduletime','$request->visiteequotalimit','','','','','','','','','','','','','','','')");
        }
        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/visit/request')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Detail Request",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $request = DB::select("CALL sp_vis_request ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $request = DB::select("CALL sp_vis_request ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dump($request);
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        if (isset($request[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.visit.request.detail', compact('data','request','city','gender','visprivacy','id'));
    }

    // public function edit($id)
    // {
    //     $data = [
    //         'judul' => "Master request",
    //     ];
    //     $temph1 = Session::get('temph1');
    //     $temph2 = Session::get('temph2');
    //     $temph3 = Session::get('temph3'); 
    //     $temph4 = Session::get('temph4');
    //     $browser = Session::get('browser');
    //     $ip = Session::get('ip'); 
    //     $id_user = Auth::guard('admin')->user()->id_member;
    //     // $request = DB::select("CALL sp_vis_request ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
    //     $request = DB::select("CALL sp_vis_request ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
    //     // dd($request);
    //     $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
    //     $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
    //     if (isset($request[0]->message)) {
    //         return redirect('/logout_error');
    //     }
    //     return view('schedules.visit.request.edit', compact('data','request','city','gender'));
    //     // if(request()->ajax())
    //     // {
    //     // 	$id_user = Auth::guard('admin')->user()->id_member;
    //     //     // $data = DB::select("SELECT * FROM request WHERE id_request=".$id);
    //     //     $data = DB::select("CALL sp_vis_request ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
    //     //     return response()->json(['result' => $data]);
    //     // }
    // }

    public function update(Request $request)
    {

        // $this->validate($request, [
        //     'namerequest'   => 'required',
        //     'noterequest' => 'required',
        //     'prefixrequest' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->picture);
        $date = date('Ymd')."_";
        $second = date('his');
        $picturelink = $request->picture_lama;
        $picturelink = substr($picturelink, 22);

        // if ($request->file("file") != null) 
        if ($request->picture != null) 
        {
            // dd("sini");
            $folderPath     = public_path('/img/visitation/');
            $image_parts    = explode(";base64,", $request->picture);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type     = $image_type_aux[1];
            $image_base64   = base64_decode($image_parts[1]);
            $id_member = Auth::guard('admin')->user()->id_member;
     
            $imageName = $date.$second.uniqid() . '.png';
     
            $imageFullPath = $folderPath.$imageName;
     
            file_put_contents($imageFullPath, $image_base64);

            // $picturelink = "/public/img/visitation".'/'.$imageName;
            $picturelink = $imageName;


            // $file = $request->file("file");
            // $imageName = $date.$second.$file->getClientOriginalName(); 
            // $tgl = date("Y-m-d");
            // $status = "berhasil";
            // $pesan = "Data berhasil di simpan";

            
            // if ($file->move('assets/img/visitation/',$imageName)) {
            //     $lokasi = "assets/img/visitation/";
            //     $picturelink = $imageName;
            // }else {
            //     $status = "error";
            //     $pesan = "Data gagal di simpan";
            // }
            // dd($urlimg);

        // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
        // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        }

        $status = "";
        if($request->isactivated == "on"){
            $status = 1;
        }else{
            $status = 0;
        }
        
        // dd($picturelink);
        // 22
        // DB::select("UPDATE request SET namerequest='$request->namerequest',noterequest='$request->noterequest' WHERE id_request='$request->id'");
        $request = DB::select("CALL sp_vis_request ('upd_request','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_request','','999','$request->id_visreason','$request->id_vispriority','$request->id_visprivacy','$request->id_city','$request->id_gender','$request->waktukunjungan','$request->namevisitee','$request->nameanggota','$request->usia','$request->telp','$picturelink','$request->catatan','$request->actualaddress','$request->latitude','$request->longitude','$request->actualzip','$request->actualremarktoreachlocation')");
        // dd($request);
        if (isset($request[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/visit/request')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM request WHERE id_request='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $request = DB::select("CALL sp_vis_request ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
        if (isset($request[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/request')->with(['success' => 'Data berhasil dihapus!']);
    }
}
