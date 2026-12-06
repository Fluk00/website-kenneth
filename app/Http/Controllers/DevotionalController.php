<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use DataTables;

use Illuminate\Support\Facades\Session;

class DevotionalController extends Controller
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

    // public function __construct()
    // {
    //     $this->middleware('auth:admin');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function devotional()
    {

        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_nonloggeduser','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd("cek");
            return view('mydevotional', compact('devotional'));
        } else {
            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_loggeduser','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            return view('mydevotionallog', compact('devotional'));
        }
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::select("CALL sp_mst_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id_devotional . '" class="edit btn btn-primary btn-sm">Edit</button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="' . $data->id_devotional . '" class="delete btn btn-danger btn-sm">Delete</button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('master.devotional.index');
    }

    public function getGuestData(Request $request)
    {
        if ($request->ajax()) {
            $id_devotional = $request->input('id_devotional', '');
            $data = DB::select("CALL sp_chc_devotional ('sel_one','','','','','','','','','','',?,'','','','','','','','','','','','','','','','','','','')", [$id_devotional]);
            // dd($data);
            return DataTables::of($data)
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id_devotional . '" class="edit btn btn-primary btn-sm">Edit</button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="' . $data->id_devotional . '" class="delete btn btn-danger btn-sm">Delete</button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('login.guestdevotional');
    }

    public function filter(Request $request)
    {
        // dd("ok");
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip');


            $sp = "sp_mst_" . $request->filter;
            $sel = "sel_statistic_" . $request->data;

            if ($request->data == "inactived") {
                $sel = "sel_statistic_" . substr($request->data, 0, -1);
            }



            $name = "name" . $request->filter;
            $id = "id_" . $request->filter;
            $note = "note" . $request->filter;
            // $name = "name".$request->filter;

            if ($request->filter == 'verse') {
                $sp = "sp_chc_" . $request->filter;
                $name = $request->filter;
                $id = "id_" . $request->filter;
                $note = $request->filter . "content";
            }

            if ($request->filter == 'marriage') {
                $sp = "sp_mst_status" . $request->filter;
                $name = "namestatus" . $request->filter;
                $id = "id_status" . $request->filter;
                $note = "notestatus" . $request->filter;
            }

            if ($request->filter == 'family') {
                $sp = "sp_mst_status" . $request->filter;
                $name = "namestatus" . $request->filter;
                $id = "id_status" . $request->filter;
                $note = "notestatus" . $request->filter;
            }
            $output = "";
            // echo($sp);
            $id_user = Auth::guard('admin')->user()->id_member;
            $filter = DB::select("CALL " . $sp . " ('$sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
            if (isset($filter[0]->message)) {
                return redirect('/logout_error');
            }

            //     echo $sel;
            // echo $sp;
            if ($filter) {
                foreach ($filter as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->$name;

                    if ($item->thumbnail == "") {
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

                        if ($item->isactivated == 1) {
                            $stat = 'Active';
                        }
                    } else {
                        $thumb = '<img src="' . url($item->thumbnail) . '" alt="">';
                    }


                    $output .= '<li class="list-group-item">' .
                        '<a href="' . url($request->filter . "/detail/" . $item->$id) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->$name . '</p>' .
                        '<p class="text-muted size-12">' . $item->$note . ' </p>' .
                        '</div>' .
                        '<div class="col align-self-top text-end">' .
                        '<p class="mb-0 size-12">' . $item->createddate . '</p>' .
                        '<p class="size-12">';
                    $output .= ' Used ';
                    if ($item->isused == 1) {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                    } else {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                    }
                    $output .= ' Active ';
                    if ($item->isactivated == 1) {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                    } else {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                    }
                    $output .= '</p></div>' .
                        '</div>' .
                        '</a>' .
                        '</li>';
                }

                // response()->json(['result' => $output, 'filter' => $request->filter]);
                return Response($output);
            }
        }
    }

    public function filterdate(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip');

            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;
            $search_devotional = DB::select("CALL sp_chc_devotional ('sel_one_bydate','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($search_devotional[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($search_devotional);

            if ($search_devotional) {

                // foreach ($search_devotional as $key => $item) {
                //     $thumbnail = "";
                //     $thumb="";
                //     $teks = $item->namedevotional;

                //     if ($item->thumbnail == "") {
                //         $teks = explode(",", $teks);

                //         foreach($teks as $t){
                //             $kata = substr($t,0,1);
                //             $thumbnail .= $kata." ";
                //         }
                //         if (isset($teks[0])) {
                //             $thumb= substr($thumbnail,0,1);
                //         }
                //         if (isset($teks[1])) {
                //             $thumb= substr($thumbnail,0,1);
                //         }

                //         $stat =  '';

                //         if($item->isactivated == 1) { 
                //             $stat = 'Active'; 
                //         }

                //     }else{
                //         $thumb= '<img src="'.url($item->thumbnail).'" alt="">';
                //     }


                //     $output.='<li class="list-group-item">'.
                //                 '<a href="'. url("devotional/detail/".$item->id_devotional).'">'.
                //                     '<div class="row">'.
                //                         '<div class="col-auto">'.
                //                             '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                //                                   $thumb.                            
                //                             '</div>'.
                //                         '</div>'.
                //                         '<div class="col align-self-center ps-0">'.
                //                             '<p class="text-color-theme mb-0">'.$item->namedevotional.'</p>'.
                //                             '<p class="text-muted size-12">'.$item->notedevotional.' </p>'.
                //                         '</div>'.
                //                         '<div class="col align-self-top text-end">'.
                //                             '<p class="mb-0">'.$item->createddate .'</p>'.
                //                             '<p class="size-12">';
                //                             $output.=' Used '; 
                //                             if($item->isused == 1) { 
                //                                 $output.=' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                //                             }else{
                //                                 $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                //                             }
                //                             $output.=' Active ';
                //                             if($item->isactivated == 1) { 
                //                                 $output.= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                //                             }else{
                //                                 $output.= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                //                             }
                //                         $output.='</p></div>'.
                //                     '</div>'.
                //                 '</a>'.
                //             '</li>';
                // }


                return Response($search_devotional);
            }
        }
    }

    public function search(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip');

            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_devotional = DB::select("CALL sp_mst_devotional ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_devotional[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_devotional) {

                foreach ($serach_devotional as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->namedevotional;

                    if ($item->thumbnail == "") {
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

                        if ($item->isactivated == 1) {
                            $stat = 'Active';
                        }
                    } else {
                        $thumb = '<img src="' . url($item->thumbnail) . '" alt="">';
                    }


                    $output .= '<li class="list-group-item">' .
                        '<a href="' . url("devotional/detail/" . $item->id_devotional) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->namedevotional . '</p>' .
                        '<p class="text-muted size-12">' . $item->notedevotional . ' </p>' .
                        '</div>' .
                        '<div class="col align-self-top text-end">' .
                        '<p class="mb-0">' . $item->createddate . '</p>' .
                        '<p class="size-12">';
                    $output .= ' Used ';
                    if ($item->isused == 1) {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                    } else {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                    }
                    $output .= ' Active ';
                    if ($item->isactivated == 1) {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span> ';
                    } else {
                        $output .= ' <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span> ';
                    }
                    $output .= '</p></div>' .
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
        $data = [
            'judul' => "Master devotional",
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

        // $devotional = DB::select("CALL sp_mst_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $devotional = DB::select("CALL sp_mst_devotional ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $sector = DB::select("CALL sp_mst_sector ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_sector = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_devotional = DB::select("CALL sp_mst_devotional ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_pooling = DB::select("CALL sp_mst_pooling ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($devotional[0]->message) && isset($sector[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_devotional[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($devotional);
        return view('master.devotional.index', compact('data', 'devotional', 'sector', 'pooling', 'compass', 'statistic_sector', 'statistic_devotional', 'statistic_compass', 'statistic_pooling'));
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namedevotional'   => 'required',
        //     'notedevotional' => 'required',
        //     'prefixdevotional' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namedevotional'        =>  $request->namedevotional,
        //     'notedevotional'         =>  $request->notedevotional
        // );

        if ($request->file("picturelinkupload") != null) {
            $file = $request->file("picturelinkupload");
            $imageName = time() . $request->jnsdoc . $file->getClientOriginalName();
            $tgl = date("Y-m-d");
            $file_ext = $file->getClientOriginalExtension();
            $file_size = $file->getSize();
            $status = "berhasil";
            $pesan = "Data berhasil di simpan";

            dd($file_ext);

            if ($file->move('assets/upload/' . $imageName)) {
                $lokasi = "assets/upload/";
                $sqlq = " INSERT INTO tr_document (regid,tglupload,nama_file,tipe_file,ukuran_file,file,jnsdoc,catdoc) VALUES('$regid','$tgl','$imageName','$file_ext','$file_size','$lokasi','$jnsdoc','$catdoc')";
                $query = DB::select($sqlq);
                if ($catdoc == 'clm') {
                    $cekDoc = DB::select(" SELECT b.jmldokumen,c.uploaded FROM tr_claim a LEFT JOIN (SELECT mstype,Count(msid) 'jmldokumen' FROM   ms_master GROUP  BY mstype) b ON b.mstype = a.doctype LEFT JOIN (SELECT regid, Count(regid) 'uploaded' FROM   tr_document WHERE  catdoc = 'clm' GROUP  BY regid) c ON c.regid = a.regid WHERE  a.regid = '$regid' ");
                    $d  = DB::select($cekDoc);
                    if ($d[0]->uploaded >= $d[0]->jmldokumen) {
                        $updClm = "UPDATE tr_claim SET softcopydt = '$sdate' WHERE regid ='$regid' AND `softcopydt` = 0"; //cegah update, saat dokumen diupload ulang
                        if (DB::select($updClm)) {
                            echo "berhasil";
                        } else {
                            $status = "error";
                            $pesan = "Data gagal di simpan";
                        }
                    } else {
                        echo "berhasil";
                    }
                } else {
                    echo "berhasil";
                }
            } else {
                $status = "error";
                $pesan = "Data gagal di simpan";
            }

            // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
            // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        }

        // $devotional = DB::select("CALL sp_mst_devotional ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','$request->namedevotional','$request->notedevotional','$request->prefixdevotional','','','','','','','','','','','','','','','')");

        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        // return redirect('/devotional')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master devotional",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $devotional = DB::select("CALL sp_mst_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $devotional = DB::select("CALL sp_mst_devotional ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($devotional);
        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.devotional.detail', compact('data', 'devotional'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master devotional",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $devotional = DB::select("CALL sp_mst_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $devotional = DB::select("CALL sp_mst_devotional ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        $seldevotional = DB::select("CALL sp_mst_devotional ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($devotional);

        if (isset($devotional[0]->message) && isset($seldevotional[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.devotional.edit', compact('data', 'devotional', 'seldevotional'));
        // if(request()->ajax())
        // {
        //  $id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM devotional WHERE id_devotional=".$id);
        //     $data = DB::select("CALL sp_mst_devotional ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namedevotional'   => 'required',
            'notedevotional' => 'required',
            'prefixdevotional' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->isactivated);
        $status = "";
        if ($request->isactivated == "on") {
            $status = 1;
        } else {
            $status = 0;
        }
        // DB::select("UPDATE devotional SET namedevotional='$request->namedevotional',notedevotional='$request->notedevotional' WHERE id_devotional='$request->id'");
        $devotional = DB::select("CALL sp_mst_devotional ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_devotional', '$request->namedevotional',' $request->notedevotional','$request->prefixdevotional','','','','','','','','','','','','','','','$status')");

        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/devotional')->with(['success' => 'Data berhasil diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM devotional WHERE id_devotional='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        $devotional = DB::select("CALL sp_mst_devotional ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");

        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/devotional')->with(['success' => 'Data berhasil dihapus!']);
    }
}
