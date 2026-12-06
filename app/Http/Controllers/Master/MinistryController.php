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

class MinistryController extends Controller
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
            $serach_ministry = DB::select("CALL sp_mst_ministry ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            // dd($serach_ministry);
            if (isset($serach_ministry[0]->message)) {
                return redirect('/logout_error');
            }

            if ($serach_ministry) {

                foreach ($serach_ministry as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->nameministry;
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
                        '<a href="' . url("ministry/detail/" . $item->id_ministry) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->nameministry . '</p>' .
                        '<p class="text-muted size-12">' . $item->noteministry . ' </p>' .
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
            'judul' => "Master ministry",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');


        $ministry = DB::select("CALL sp_mst_ministry ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','') ");
        $statistic_ministry = DB::select("CALL sp_mst_ministry ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        $commission = DB::select("CALL sp_mst_commission ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_commission = DB::select("CALL sp_mst_commission ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($ministry[0]->message) && isset($commission[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_commission[0]->message) && isset($statistic_ministry[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($statistic_ministry);
        // dd(DB::select("SELECT * FROM chc_ministry"));
        return view('master.ministry.index', compact('data', 'ministry', 'commission', 'statistic_commission', 'statistic_ministry'));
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

        $ministry = DB::select("CALL sp_mst_ministry ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->nameministry','$request->noteministry','','','','','','','','','','','','','','','')");
        // dd($request);


        if (isset($ministry[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/ministry')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master ministry",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $ministry = DB::select("CALL sp_mst_ministry ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $ministry = DB::select("CALL sp_mst_ministry ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($ministry);
        if (isset($ministry[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.ministry.detail', compact('data', 'ministry'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master ministry",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        // $ministry = DB::select("CALL sp_mst_ministry ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $ministry = DB::select("CALL sp_mst_ministry ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        $selministry = DB::select("CALL sp_mst_ministry ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($ministry);

        if (isset($ministry[0]->message) && isset($selministry[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.ministry.edit', compact('data', 'ministry', 'selministry'));
        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM ministry WHERE id_ministry=".$id);
        //     $data = DB::select("CALL sp_mst_ministry ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'nameministry'   => 'required',
            'noteministry' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;


        // DB::select("UPDATE ministry SET nameministry='$request->nameministry',noteministry='$request->noteministry' WHERE id_ministry='$request->id'");
        $ministry = DB::select("CALL sp_mst_ministry ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_ministry','','$request->nameministry','$request->noteministry','','','','','','','','','','','','','','','')");

        if (isset($ministry[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/ministry')->with(['success' => 'Data berhasil diubah!']);
    }

    public function destroy($id)
    {
        // DB::select("DELETE FROM ministry WHERE id_ministry='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3');
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip');
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;
        $ministry = DB::select("CALL sp_mst_ministry ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");

        if (isset($ministry[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/ministry')->with(['success' => 'Data berhasil dihapus!']);
    }
}
