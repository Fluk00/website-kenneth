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

class EventController extends Controller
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
        if ($request->ajax()) {
            $data = DB::select("CALL sp_mst_eventregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id_eventregular . '" class="edit btn btn-primary btn-sm">Edit</button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="' . $data->id_eventregular . '" class="delete btn btn-danger btn-sm">Delete</button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('master.event.index');
    }

    public function searchregular(Request $request)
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
            $serach_eventregular = DB::select("CALL sp_mst_eventregular ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_eventregular[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_eventregular) {

                foreach ($serach_eventregular as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->nameeventregular;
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
                        '<a href="' . url("eventregular/detail/" . $item->id_eventregular) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->nameeventregular . '</p>' .
                        '<p class="text-muted size-12">' . $item->noteeventregular . ' </p>' .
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

    public function searchnonregular(Request $request)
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
            $serach_eventnonregular = DB::select("CALL sp_mst_eventnonregular ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_eventnonregular[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_eventnonregular) {

                foreach ($serach_eventnonregular as $key => $s) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->nameeventnonregular;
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


                    $output .= '<li class="list-group-item">' .
                        '<a href="' . url("eventnonregular/detail/" . $item->id_eventnonregular) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->nameeventnonregular . '</p>' .
                        '<p class="text-muted size-12">' . $item->noteeventnonregular . ' </p>' .
                        '</div>' .
                        '<div class="col align-self-top text-end">' .
                        '<p class="mb-0">' . $item->createddate . '</p>' .
                        '<p class="text-muted size-12">';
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
            'judul' => "Master eventregular",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');

        // echo "<br> TEMPH 1 = ".$temph1;
        // echo "<br> TEMPH 2 = ".$temph2;
        // echo "<br> TEMPH 3 = ".$temph3;
        // echo "<br> TEMPH 4 = ".$temph4;


        // $eventregular = DB::select("CALL sp_mst_eventregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventregular = DB::select("CALL sp_mst_eventregular ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','') ");
        $nonregular = DB::select("CALL sp_mst_eventnonregular ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','') ");
        $ethnic = DB::select("CALL sp_mst_ethnic ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_nonregular = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_eventregular = DB::select("CALL sp_mst_eventregular ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_ethnic = DB::select("CALL sp_mst_ethnic ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        $blood = DB::select("CALL sp_mst_blood ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        if (isset($eventregular[0]->message) && isset($nonregular[0]->message) && isset($blood[0]->message) && isset($ethnic[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_eventregular[0]->message) && isset($statistic_eventnonregular[0]->message) && isset($statistic_ethnic[0]->message)) {
            return redirect('/logout_error');
        }
        // dd("",$eventregular); 
        return view('master.event.index', compact('data', 'eventregular', 'nonregular', 'statistic_eventregular', 'statistic_ethnic', 'statistic_eventnonregular'));
    }

    public function storeReg(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;


        $eventregular = DB::select("CALL sp_mst_eventregular ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','1','$request->nameeventregular','$request->shortnameeventregular','$request->noteeventregular','x','x','x','x','x','x','x','x','x','x','x','','','')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/event')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function storeNonReg(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;


        $eventregular = DB::select("CALL sp_mst_eventnonregular ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','1','$request->nameeventnonregular','$request->shortnameeventnonregular','$request->noteeventnonregular','x','x','x','x','x','x','x','x','x','x','x','','','')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/event')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function storenonregular(Request $request)
    {
        // $this->validate($request, [
        //     'nameeventregular'   => 'required',
        //     'noteeventregular' => 'required',
        //     'prefixeventregular' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;

        $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','1','$request->nameeventnonregular','$request->shortnameeventnonregular','$request->noteeventnonregular','x','x','x','x','x','x','x','x','x','x','x','','','')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/event')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detailRegular($id)
    {
        $data = [
            'judul' => "Master Event Regular",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $eventregular = DB::select("CALL sp_mst_eventregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventregular = DB::select("CALL sp_mst_eventregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($eventregular);
        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.event.detailregular', compact('data', 'eventregular'));
    }

    public function detailNonRegular($id)
    {

        $data = [
            'judul' => "Master Event Non Regular",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $eventregular = DB::select("CALL sp_mst_eventregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($eventnonregular);
        if (isset($eventnonregular[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.event.detailnonregular', compact('data', 'eventnonregular'));
    }

    public function editRegular($id)
    {
        $data = [
            'judul' => "Master eventregular",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $eventregular = DB::select("CALL sp_mst_eventregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventregular = DB::select("CALL sp_mst_eventregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($eventregular);

        if (isset($eventregular[0]->message) && isset($seleventregular[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.event.editregular', compact('data', 'eventregular'));
    }

    public function editNonRegular($id)
    {
        $data = [
            'judul' => "Master eventnonregular",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($eventnonregular);

        if (isset($eventnonregular[0]->message) && isset($seleventnonregular[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.event.editnonregular', compact('data', 'eventnonregular'));
    }

    public function updateReg(Request $request)
    {

        $this->validate($request, [
            'nameeventregular'   => 'required',
            'noteeventregular' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;

        $status = "";
        if ($request->isactivated == "on") {
            $status = 1;
        } else {
            $status = 0;
        }

        // DB::select("UPDATE eventregular SET nameeventregular='$request->nameeventregular',noteeventregular='$request->noteeventregular' WHERE id_eventregular='$request->id'");
        $eventregular = DB::select("CALL sp_mst_eventregular ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','','$request->nameeventregular','$request->noteeventregular','$request->shortnameeventregular','','','','','','','','','','','','','','$status')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/event')->with(['success' => 'Data berhasil diubah!']);
    }

    public function updateNonReg(Request $request)
    {

        $this->validate($request, [
            'nameeventnonregular'   => 'required',
            'noteeventnonregular' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;

        $status = "";
        if ($request->isactivated == "on") {
            $status = 1;
        } else {
            $status = 0;
        }

        // DB::select("UPDATE eventregular SET nameeventregular='$request->nameeventregular',noteeventregular='$request->noteeventregular' WHERE id_eventregular='$request->id'");
        $eventregular = DB::select("CALL sp_mst_eventnonregular ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','','$request->nameeventnonregular','$request->noteeventnonregular','$request->shortnameeventnonregular','','','','','','','','','','','','','','$status')");

        if (isset($eventnonregular[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/event')->with(['success' => 'Data berhasil diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroyReg($id)
    {
        // DB::select("DELETE FROM eventregular WHERE id_eventregular='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        $eventregular = DB::select("CALL sp_mst_eventregular ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");

        if (isset($eventregular[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/event')->with(['success' => 'Data berhasil dihapus!']);
    }


    public function destroyNonReg($id)
    {
        // DB::select("DELETE FROM eventregular WHERE id_eventregular='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        $eventregular = DB::select("CALL sp_mst_eventnonregular ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");

        if (isset($eventnonregular[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/event')->with(['success' => 'Data berhasil dihapus!']);
    }
}
