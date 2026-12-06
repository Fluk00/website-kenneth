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
use Session;
// use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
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

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $id_user = Auth::guard('admin')->user()->id_member;
        $data = [
            'judul' => "Master Education",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');


        $education = DB::select("CALL sp_mst_education ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        $statistic_education = DB::select("CALL sp_mst_education ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $occupation = DB::select("CALL sp_mst_occupation ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($occupation);
        $statistic_occupation = DB::select("CALL sp_mst_occupation ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $hobby = DB::select("CALL sp_mst_hobby ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_hobby = DB::select("CALL sp_mst_hobby ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($education[0]->message) && isset($statistic_education[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($statistic_hobby);
        return view('master.education.index', compact('data', 'education', 'statistic_education', 'occupation', 'statistic_occupation', 'hobby', 'statistic_hobby'));
    }


    public function search(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');


            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_education = DB::select("CALL sp_mst_education ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_education[0]->message)) {
                return redirect('/logout_error');
            }
            if ($serach_education) {

                foreach ($serach_education as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->nameeducation;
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

                    $stat =  '';

                    if ($item->isactivated == 1) {
                        $stat = 'Active';
                    }


                    $output .= '<li class="list-group-item">' .
                        '<a href="' . url("education/detail/" . $item->id_education) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->nameeducation . '</p>' .
                        '<p class="text-muted size-12">' . $item->noteeducation . ' </p>' .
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

    public function detail($id)
    {
        $data = [
            'judul' => "Master Education",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $education = DB::select("CALL sp_mst_education ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $education = DB::select("CALL sp_mst_education ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($education);
        return view('master.education.detail', compact('data', 'education'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master Education",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member();
        // $education = DB::select("CALL sp_mst_education ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $education = DB::select("CALL sp_mst_education ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($education);
        return view('master.education.detail', compact('data', 'education'));
    }

    public function store(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;

        $education = DB::select("CALL sp_mst_education ('ins','$temph1','$temph2','$temph3','$temph4', '$id_user', '$ip', '$browser', '', '','','', '', '', '$request->nameeducation', '$request->noteeducation', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '')");
        //dd($request);

        if (isset($education[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/education')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'nameeducation'   => 'required',
            'noteeducation' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;


        // DB::select("UPDATE education SET nameeducation='$request->nameministry',noteeducation='$request->noteeducation' WHERE id_education='$request->id'");
        $education = DB::select("CALL sp_mst_ministry ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_education','','$request->nameeducation','$request->noteeducation','','','','','','','','','','','','','','','')");

        if (isset($education[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/ministry')->with(['success' => 'Data berhasil diubah!']);
    }
}
