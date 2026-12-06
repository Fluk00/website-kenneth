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

class EventsController extends Controller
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
            $data = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id_events . '" class="edit btn btn-primary btn-sm">Edit</button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="' . $data->id_events . '" class="delete btn btn-danger btn-sm">Delete</button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('schedules.events.index');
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
            $serach_events = DB::select("CALL sp_sch_qrcode_eventregular ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_events[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_events) {

                foreach ($serach_events as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->eventregularname;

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
                        '<a href="' . url("events/detail/" . $item->id_qrcode) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->eventregularname . '</p>' .
                        '<p class="text-muted size-12">' . $item->keterangan . ' </p>' .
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
        // dd('oke');

        // dd(Auth::guard('admin')->user()->id_member);
        $id_user = Auth::guard('admin')->user()->id_member;
        $data = [
            'judul' => "Master events",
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

        // $events = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventnonregular = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_sector = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_events = DB::select("CALL sp_sch_qrcode ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_pooling = DB::select("CALL sp_mst_pooling ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump($events);
        if (isset($eventregular[0]->message) && isset($eventnonregular[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_events[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.events.index', compact('data', 'eventregular', 'eventnonregular', 'news', 'pooling', 'compass', 'statistic_sector', 'statistic_events', 'statistic_compass', 'statistic_pooling'));
    }

    public function add()
    {
        // dd('benar');

        $data = [
            'judul' => "Master events",
        ];
        // dd(Auth::guard('admin')->user());
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventregular = DB::select("CALL sp_mst_eventregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $locationroom = DB::select("CALL sp_mst_locationroom ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($locationroom);
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($city);
        return view('schedules.events.add', compact('data', 'eventregular', 'locationroom', 'city'));
    }

    public function store(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;


        // i12 id_eventregulartype,
		// i13 actualcity,
		// i14 id_locationroom,
		// i19 eventregularname,
		// i15 tanggal,
		// i16 jam,
		// i17 sesi,
		// i20 speaker,
		// i21 keterangan,
		// i22 insideoroutside,
		// i23 latitude,
		// i24 longitude,
		// i25 actualaddress,
		// i26 actualzip,
		// i27 actualremarktoreachlocation,
		// i5 createdby

        $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('insert_eventregular','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_eventregular_mst','$request->id_city','$request->id_locationroom','$request->datefrom','$request->timefrom','$request->dateto','$request->timeto','$request->nameeventregular','$request->speaker','$request->description','$request->insideoroutside','$request->outsidelatitude','$request->outsidelongitude','$request->outsideaddress','$request->outsidezip','$request->actualremarktoreachlocation','','','')");

        // dd($eventregular);

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }

        return redirect('/events')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id_qrcode)
    {
        // dd('oke');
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
        $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");
        // dd($eventregular);

        $data = DB::select("CALL sp_mst_eventregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $locationroom = DB::select("CALL sp_mst_locationroom ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        // dump($locationroom);
        // dd($eventregular);
        // dd($data);
        // dd($city);

        // if (isset($eventregular[0]->message)) {
        //     return redirect('/logout_error');
        // }


        return view('schedules.events.detail', compact('locationroom', 'eventregular', 'data', 'city'));
    }

    public function edit($id_qrcode)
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

        $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");
        $data = DB::select("CALL sp_mst_eventregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $locationroom = DB::select("CALL sp_mst_locationroom ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($data);
        return view('schedules.events.edit', compact('locationroom', 'eventregular', 'data', 'city'));
        // if(request()->ajax())
        // {
        //  $id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM events WHERE id_events=".$id);
        //     $data = DB::select("CALL sp_sch_qrcode ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {
        // dump('masuk sini');
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;

        // dd($request);
        // dump('cek param i13 = ' . $request->id_city);
        // dump('cek param i14 = ' . $request->eventregularname);
        // dump('cek param i15 = ' . $request->tanggal);
        // dd('ya');
        // dump('cek param i16 = ' . $request->timefrom);
        // dump('cek param i17 = ' . $request->dateto);
        // dd('cek param i18 = ' . $request->timeto);
        // dump('cek param i19 = ' . $request->nameeventregular);
        // dump('cek param i20 = ' . $request->speaker);
        // dd('cek param i21 = ' . $request->keterangan);
        // dump('cek param i22 = ' . $request->insideoroutside);
        // dump('cek param i23 = ' . $request->outsidelatitude);
        // dump('cek param i24 = ' . $request->outsidelongitude);
        // dump('cek param i25 = ' . $request->outsideaddress);
        // dd('cek param i26 = ' . $request->outsidezip);

        // dd($request->isactivated);
        // $status = "";
        // if ($request->isactivated == "on") {
        //     $status = 1;
        // } else {
        //     $status = 0;
        // }
        $data = DB::select("CALL sp_sch_qrcode_eventregular ('upd_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_qrcode','$request->nameeventregular','$request->id_city','','$request->tanggal','$request->timefrom','$request->dateto','$request->timeto','$request->eventregularname','$request->speaker','$request->keterangan','$request->insideoroutside','$request->outsidelatitude','$request->outsidelongitude','$request->outsideaddress','$request->outsidezip','$request->actualremarktoreachlocation','$request->locationbuilding','','')");
        // dd('cek param i12 = ' . $request->nameeventregular);
        // dd('cek param i27 = ' . $request->actualremarktoreachlocation);

        // $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('insert_eventregular','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_eventregular_mst','','','$request->datefrom','$request->timefrom','$request->dateto','$request->timeto','$request->nameeventregular','$request->speaker','$request->description','$request->insideoroutside','$request->outsidelatitude','$request->outsidelongitude','$request->outsideaddress','$request->outsidezip','$request->id_locationroom','','','')");

        // dd($data);

        // dump('cek param i11 = ' . $request->id_qrcode);
        // dump('cek param i13 = ' . $request->id_city);
        // dump('cek param i14 = ' . $request->eventregularname);
        // dump('cek param i15 = ' . $request->datefrom);
        // dump('cek param i16 = ' . $request->timefrom);
        // dump('cek param i17 = ' . $request->dateto);
        // dump('cek param i18 = ' . $request->timeto);
        // dump('cek param i19 = ' . $request->nameeventregular);
        // dump('cek param i20 = ' . $request->speaker);
        // dump('cek param i21 = ' . $request->description);
        // dump('cek param i22 = ' . $request->insideoroutside);
        // dump('cek param i23 = ' . $request->outsidelatitude);
        // dump('cek param i24 = ' . $request->outsidelongitude);
        // dump('cek param i25 = ' . $request->outsideaddress);
        // dd('cek param i26 = ' . $request->outsidezip);
        // dd('cek param i27 = ' . $request->id_locationroom);
        if (isset($data[0]->message)) {
            return redirect('/logout_error');
        }

        return redirect('/events')->with(['success' => 'Data berhasil diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_qrcode)
    {
        // DB::select("DELETE FROM events WHERE id_events='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        $eventregular = DB::select("CALL sp_sch_qrcode_eventregular ('del_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/events')->with(['success' => 'Data berhasil dihapus!']);
    }
}
