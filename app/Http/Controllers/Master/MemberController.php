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

class MemberController extends Controller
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

    public function search(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
                    $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 

            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_member = DB::select("CALL sp_mst_statusmember ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            // dd($serach_member);
            if (isset($serach_member[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_member){

                foreach ($serach_member as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namestatusmember;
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

                    $stat =  '';

                    if($item->isactivated == 1) { 
                        $stat = 'Active'; 
                    }

                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("statusmember/detail/".$item->id_statusmember).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namestatusmember.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notestatusmember.' </p>'.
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
            'judul' => "Master Member",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser'); 


        $member = DB::select("CALL sp_mst_statusmember ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','') ");
        $statistic_member = DB::select("CALL sp_mst_statusmember ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        $mutation = DB::select("CALL sp_mst_mutation ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_mutation = DB::select("CALL sp_mst_mutation ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        if (isset($member[0]->message) && isset($mutation[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_mutation[0]->message) && isset($statistic_member[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($mutation);
        // dd(DB::select("SELECT * FROM chc_member"));
        return view('master.member.index', compact('data','member','mutation','statistic_mutation','statistic_member'));
    }

    // public function store(Request $request) 
    // {
    //     // $this->validate($request, [
    //     //     'namestatusmember'   => 'required',
    //     //     'notestatusmember' => 'required',
    //     //     'prefixmember' => 'required',
    //     // ]);
    //     $temph1 = Session::get('temph1');
    //     $temph2 = Session::get('temph2');
    //     $temph3 = Session::get('temph3'); 
    //     $temph4 = Session::get('temph4');
            // $ip = Session::get('ip'); 
            // $browser = Session::get('browser'); 
    //     $id_user = Auth::guard('admin')->user()->id_member;

    //     // $form_data = array(
    //     //     'namestatusmember'        =>  $request->namestatusmember,
    //     //     'notestatusmember'         =>  $request->notestatusmember
    //     // );

    //     $member = DB::select("CALL sp_mst_statusmember ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->namestatusmember','$request->notestatusmember','','','','','','','','','','','','','','','')");
    //     // dd($request);


    //     if (isset($member[0]->message)) {
    //         return redirect('/logout_error');
    //     }

    //     // return response()->json(['success' => 'Data Added successfully.']);
    //     return redirect('/member')->with(['success' => 'Data berhasil disimpan!']);
    // }

    public function detail($id)
    {
        $data = [
            'judul' => "Master member",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
                $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $member = DB::select("CALL sp_mst_statusmember ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $member = DB::select("CALL sp_mst_statusmember ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($member);
        if (isset($member[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.member.detail', compact('data','member'));
    }

    // public function edit($id)
    // {
    //     $data = [
    //         'judul' => "Master member",
    //     ];
    //     $temph1 = Session::get('temph1');
    //     $temph2 = Session::get('temph2');
    //     $temph3 = Session::get('temph3'); 
    //     $temph4 = Session::get('temph4');
            // $ip = Session::get('ip'); 
            // $browser = Session::get('browser'); 
    //     $id_user = Auth::guard('admin')->user()->id_member;
    //     // $member = DB::select("CALL sp_mst_statusmember ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
    //     $member = DB::select("CALL sp_mst_statusmember ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
    //     $selmember = DB::select("CALL sp_mst_statusmember ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
    //     // dd($member);

    //     if (isset($member[0]->message) && isset($selmember[0]->message)) {
    //         return redirect('/logout_error');
    //     }
    //     return view('master.member.edit', compact('data','member','selmember'));
    //     // if(request()->ajax())
    //     // {
    //     // 	$id_user = Auth::guard('admin')->user()->id_member;
    //     //     // $data = DB::select("SELECT * FROM member WHERE id_member=".$id);
    //     //     $data = DB::select("CALL sp_mst_statusmember ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
    //     //     return response()->json(['result' => $data]);
    //     // }
    // }

    // public function update(Request $request)
    // {

    //     $this->validate($request, [
    //         'namestatusmember'   => 'required',
    //         'notestatusmember' => 'required',
    //     ]);
    //     $temph1 = Session::get('temph1');
    //     $temph2 = Session::get('temph2');
    //     $temph3 = Session::get('temph3'); 
    //     $temph4 = Session::get('temph4');
            // $ip = Session::get('ip'); 
            // $browser = Session::get('browser'); 
    //     $id_user = Auth::guard('admin')->user()->id_member;
        

    //     // DB::select("UPDATE member SET namestatusmember='$request->namestatusmember',notestatusmember='$request->notestatusmember' WHERE id_member='$request->id'");
    //     $member = DB::select("CALL sp_mst_statusmember ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_member', '$request->namestatusmember',' $request->notestatusmember','$request->prefixmember','','','','','','','','','','','','','','','')");

    //     if (isset($member[0]->message)) {
    //         return redirect('/logout_error');
    //     }
    //     return redirect('/member')->with(['success' => 'Data berhasil diubah!']);

    // }

    // /**
    //  * Remove the specified resource from storage.
    //  *
    //  * @param  \App\Sample_data  $sample_data
    //  * @return \Illuminate\Http\Response
    //  */
    // public function destroy($id)
    // {
    //     // DB::select("DELETE FROM member WHERE id_member='$id'");
    //     $temph1 = Session::get('temph1');
    //     $temph2 = Session::get('temph2');
    //     $temph3 = Session::get('temph3'); 
    //     $temph4 = Session::get('temph4');
            // $ip = Session::get('ip'); 
            // $browser = Session::get('browser'); 
    //     $id_user = Auth::guard('admin')->user()->id_member;
    //     $member = DB::select("CALL sp_mst_statusmember ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
    //     if (isset($member[0]->message)) {
    //         return redirect('/logout_error');
    //     }
    //     return redirect('/member')->with(['success' => 'Data berhasil dihapus!']);
    // }
}
