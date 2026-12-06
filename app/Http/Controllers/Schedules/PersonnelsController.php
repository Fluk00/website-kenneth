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

class PersonnelsController extends Controller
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
                    $button = '<button type="button" name="edit" id="' . $data->id_eventregularrolemember . '" class="edit btn btn-primary btn-sm">Edit</button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="' . $data->id_eventregularrolemember . '" class="delete btn btn-danger btn-sm">Delete</button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('schedules.personnels.index');
    }

    public function filter(Request $request)
    {
        // zdd("ok");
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
            $serach_personnel = DB::select("CALL sp_sch_qrcode_eventregular ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_personnel[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($serach_personnel);

            if ($serach_personnel) {

                foreach ($serach_personnel as $key => $item) {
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
                        '<a href="' . url("schedule/eventreg/detail/" . $item->id_eventregulartype) . '">' .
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
                        '<p class="mb-0">' . $item->insideoroutside . '</p>' .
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

    public function user_list(Request $request)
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
            $serach_personnel = DB::select("CALL sp_sch_eventregular ('sel_one_personnel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->filter','','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_personnel[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($serach_personnel);

            if ($serach_personnel) {

                foreach ($serach_personnel as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->namemember;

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
                        '<div class="row">' .
                        '<div class="col align-self-center">' .
                        '<p class="text-color-theme mb-0">' . $item->namemember . '</p>' .
                        '<p class="text-muted size-12">' . $item->namerole . ' </p>' .
                        '</div>' .
                        '</div>' .
                        '</li>';
                }


                return Response($output);
            }
        }
    }

    public function personnel_modal(Request $request)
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
            $serach_personnel = DB::select("CALL sp_sch_personnel ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->filter','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_personnel[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($serach_personnel);

            if ($serach_personnel) {

                // foreach ($serach_personnel as $key => $item) {


                $output .= '<div class="row">' .
                    '<div class="col-3">' .

                    '<div class="nav flex-column nav-pills" role="tablist" aria-orientation="vertical">';
                if (isset($serach_personnel[0]->nameeventregular)) {
                    $output .= '<button  class="nav-link active" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu1" type="button" role="tab" aria-controls="menu1"  aria-selected="true">' . $serach_personnel[0]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[1]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu2" type="button" role="tab" aria-controls="menu2"  aria-selected="true">' . $serach_personnel[1]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[2]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu3" type="button" role="tab" aria-controls="menu3"  aria-selected="true">' . $serach_personnel[2]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[3]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu4" type="button" role="tab" aria-controls="menu4"  aria-selected="true">' . $serach_personnel[3]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[4]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu5" type="button" role="tab" aria-controls="menu5"  aria-selected="true">' . $serach_personnel[4]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[5]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu6" type="button" role="tab" aria-controls="menu6"  aria-selected="true">' . $serach_personnel[5]->nameeventregular . '</button>';
                }
                if (isset($serach_personnel[6]->nameeventregular)) {
                    $output .= '<button  class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#menu7" type="button" role="tab" aria-controls="menu7"  aria-selected="true">' . $serach_personnel[6]->nameeventregular . '</button>';
                }

                $output .= '</div>' .
                    '</div>' .
                    '<div class="col-9">' .
                    '<div class="tab-content">';

                if (isset($serach_personnel[0]->nameeventregular)) {
                    $output .= '<div class="tab-pane fade show active" id="menu1" role="tabpanel" >' .
                        'menu 1' .
                        '<ul class="list-group list-group-flush bg-none">' .

                        '</ul>' .
                        '</div>';
                }
                if (isset($serach_personnel[1]->nameeventregular)) {
                    $output .= '<div class="tab-pane fade show active" id="menu2" role="tabpanel" >' .
                        'menu 2' .
                        '<ul class="list-group list-group-flush bg-none">' .

                        '</ul>' .
                        '</div>';
                }
                if (isset($serach_personnel[2]->nameeventregular)) {
                    $output .= '<div class="tab-pane fade show active" id="menu3" role="tabpanel" >' .
                        'menu 3' .
                        '<ul class="list-group list-group-flush bg-none">' .

                        '</ul>' .
                        '</div>';
                }
                if (isset($serach_personnel[3]->nameeventregular)) {
                    $output .= '<div class="tab-pane fade show active" id="menu4" role="tabpanel" >' .
                        'menu 4' .
                        '<ul class="list-group list-group-flush bg-none">' .

                        '</ul>' .
                        '</div>';
                }
                if (isset($serach_personnel[4]->nameeventregular)) {
                    $output .= '<div class="tab-pane fade show active" id="menu5" role="tabpanel" >' .
                        'menu 5' .
                        '<ul class="list-group list-group-flush bg-none">' .

                        '</ul>' .
                        '</div>';
                }

                $output .= '</div>' .
                    '</div>' .
                    '</div>';
                // }


                return Response($output);
            }
        }
    }

    public function job_list(Request $request)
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
            $serach_personnel = DB::select("CALL sp_sch_personnel ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->filter','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_personnel[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($serach_personnel);

            if ($serach_personnel) {

                foreach ($serach_personnel as $key => $item) {


                    $output .= '<button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#menu1" type="button" role="tab" aria-controls="menu1" aria-selected="true">' . $item->nameeventregular . '</button>';
                }


                return Response($output);
            }
        }
    }

    public function index()
    {
        //dd('iya');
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

        // $events = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventsnonreg = DB::select("CALL sp_sch_eventnonregular ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventreg = DB::select("CALL sp_sch_qrcode_eventregular ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $personnel = DB::select("CALL sp_sch_personnel ('sel_all_reg','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_eventreg = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_eventsnonreg = DB::select("CALL sp_sch_eventnonregular ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_personnel = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump($eventreg, $eventsnonreg, $personnel);
        // dump($eventreg);
        // dump($eventsnonreg);
        // dump($personnel);
        if (isset($eventsnonreg[0]->message) && isset($eventreg[0]->message) && isset($personnel[0]->message) && isset($compass[0]->message) && isset($statistic_eventreg[0]->message) && isset($statistic_eventsnonreg[0]->message) && isset($statistic_personnel[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($eventsnonreg);
        return view('schedules.personnels.index', compact('data', 'eventsnonreg', 'eventreg', 'personnel', 'compass', 'statistic_eventreg', 'statistic_eventsnonreg', 'statistic_compass', 'statistic_personnel'));
    }

    public function add()
    {
        //dd("addd");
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

        // dd($temph1,$temph2,$temph3,$temph4,$id_user);

        $events = DB::select("CALL sp_sch_qrcode ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($events);
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }

        //$visprivacy = DB::select("CALL sp_mst_visprivacy ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visprivacy = DB::select("CALL sp_chc_member ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");


        //$visreason = DB::select("CALL sp_mst_visreason ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $visreason = DB::select("CALL sp_sch_qrcode ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");


        //$vispriority = DB::select("CALL sp_mst_vispriority ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_role ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($visprivacy);
        // dd($events);
        return view('schedules.personnels.add', compact('data', 'visprivacy', 'visreason', 'city', 'gender', 'vispriority'));
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namedevotional'   => 'required',
        //     'notedevotional' => 'required',
        //     'prefixdevotional' => 'required',
        // ]);
        // dd("ABC123");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        $id_user = Auth::guard('admin')->user()->id_member;
        $username = Auth::guard('admin')->user()->username;
        $date = date('Ymd') . "_";
        $second = date('his');

        $id_member_data = "";
        $id_role_data = "";
        for ($i = 1; $i <= 5; $i++) {
            $judul1 = 'id_member' . $i;
            $judul2 = 'id_role' . $i;
            $id_member_data .= $request->$judul1 . "#";
            $id_role_data .= $request->$judul2 . "#";
        }
        // dd($id_role_data);

        $devotional = DB::select("CALL sp_sch_personnel ('insert_reg','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','$request->status','$request->id_visreason','$request->waktukunjungan','$request->catatan','','','','$id_role_data','$id_member_data','','','','','','','','','')");
        
        if (isset($devotional[0]->message)) {
            return redirect('/logout_error');
        }

        // dd("$devotional");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/schedule/personnels')->with(['success' => 'Data berhasil disimpan!']);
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
        return view('schedules.personnels.edit', compact('data', 'event'));
    }

    public function detail($id)
    {
        // dd("advd");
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
        $personnels = DB::select("CALL sp_sch_qrcode ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($personnels);
        // if (isset($events[0]->message)) {
        //     return redirect('/logout_error');
        // }
        return response()->json($personnels);
        // return Response::json($personnels);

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
        $devotional = DB::select("CALL sp_chc_devotional ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_eventregularrolemember','','','$request->datedisplay','$request->namedevotional','','$request->versecontent','$request->description','$request->descriptionend1','$request->descriptionend2','$picturelink','$request->author','','','','','','','','$request->isactivated')");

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
        // DB::select("DELETE FROM devotional WHERE id_eventregularrolemember='$id'");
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
