<?php

namespace App\Http\Controllers\Schedules;

use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class CalenderController extends Controller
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

    public function __construct()
    {
        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            return redirect('/login');
        }
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::select("CALL sp_chc_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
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
        return view('schedules.calender.index');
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
            $serach_devotional = DB::select("CALL sp_chc_devotional ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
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
        // dd('benar');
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


        // dd($temph1,$temph2,$temph3,$temph4,$id_user);

        $events = DB::select("CALL sp_sch_qrcode ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($events);
        if (isset($events[0]->message) && isset($news[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($devotional);
        return view('schedules.calender.index', compact('data', 'events', 'news'));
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
        return view('schedules.calender.add', compact('data'));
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
        $username = Auth::guard('admin')->user()->username;
        $picturelink = $request->picturelink;
        $authorlink = $request->authorlink;
        $date = date('Ymd') . "_";
        $second = date('his');

        if ($request->file("picturelinkupload") != null) {
            $file = $request->file("picturelinkupload");
            $imageName = 'banner_' . $date . $second . $file->getClientOriginalName();
            $tgl = date("Y-m-d");
            $file_ext = $file->getClientOriginalExtension();
            $file_size = $file->getSize();
            $status = "berhasil";
            $pesan = "Data berhasil di simpan";


            if ($file->move('assets/img/devotional/', $imageName)) {
                $lokasi = "assets/img/devotional/";
                $picturelink = $lokasi . $imageName;
            } else {
                $status = "error";
                $pesan = "Data gagal di simpan";
            }
            // dd($imageName);

            // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
            // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        }

        if ($request->file("authorlinkupload") != null) {
            $file = $request->file("authorlinkupload");
            $imageName = str_replace(' ', '', $request->author) . '_' . $date . $second . $file->getClientOriginalName();
            $tgl = date("Y-m-d");
            $file_ext = $file->getClientOriginalExtension();
            $file_size = $file->getSize();
            $status = "berhasil";
            $pesan = "Data berhasil di simpan";


            if ($file->move('assets/img/devotional/', $imageName)) {
                $lokasi = "assets/img/devotional/";
                $authorlink = $lokasi . $imageName;
            } else {
                $status = "error";
                $pesan = "Data gagal di simpan";
            }
            // dd($imageName);

            // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
            // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        }
        // dd($request);

        $devotional = DB::select("CALL sp_chc_devotional ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->datedisplay','$request->namedevotional','$request->verse','$request->versecontent','$request->description','$request->descriptionend1','$request->descriptionend2','$picturelink','$request->author','$authorlink','$username','','','','','','')");

        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/devotional')->with(['success' => 'Data berhasil disimpan!']);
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
        // $devotional = DB::select("CALL sp_chc_devotional ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $event = DB::select("CALL sp_sch_qrcode ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($devotional);
        if (isset($event[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.calender.edit', compact('data', 'event'));
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master events",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $events = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $calender = DB::select("CALL sp_sch_qrcode ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($events);
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }
        return response()->json($calender);
        // return Response::json($calender);

    }

    public function update(Request $request)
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
        // dd($request->isactivated);
        // $status = "";
        // if($request->isactivated == "on"){
        //     $status = 1;
        // }else{
        //     $status = 0;
        // }

        $picturelink = $request->picturelink;

        if ($request->file("picturelinkupload") != null) {
            $file = $request->file("picturelinkupload");
            $imageName = 'banner' . time() . $file->getClientOriginalName();
            $tgl = date("Y-m-d");
            $file_ext = $file->getClientOriginalExtension();
            $file_size = $file->getSize();
            $status = "berhasil";
            $pesan = "Data berhasil di simpan";


            if ($file->move('assets/upload/devotional/', $imageName)) {
                $lokasi = "assets/upload/devotional/";
                $picturelink = $lokasi . $imageName;
            } else {
                $status = "error";
                $pesan = "Data gagal di simpan";
            }
            // dd($imageName);

            // return redirect()->intended('pengajuan/edit/'.$request->regid)->with('success', 'Data Berhasil dihapus');
            // dd(DB::select("SELECT * FROM tr_document WHERE regid='$regid'")); 
        }
        $devotional = DB::select("CALL sp_chc_devotional ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_devotional','','','$request->datedisplay','$request->namedevotional','','$request->versecontent','$request->description','$request->descriptionend1','$request->descriptionend2','$picturelink','$request->author','','','','','','','','$request->isactivated')");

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
        // dd($id);
        $devotional = DB::select("CALL sp_chc_devotional ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");

        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/devotional')->with(['success' => 'Data berhasil dihapus!']);
    }
}
