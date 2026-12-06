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

class ChurchController extends Controller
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
            $data = DB::select("CALL sp_mst_church ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_church.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_church.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.church.index');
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
            $serach_church = DB::select("CALL sp_mst_church ('search', '$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_church[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_church){

                foreach ($serach_church as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namechurch;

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
                                '<a href="'. url("church/detail/".$item->id_church).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namechurch.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notechurch.' </p>'.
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
            'judul' => "Master church",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');  

        // dd($temph1,$temph2,$temph3,$temph4,$id_user);
        // $temph1v = "$2y$10$HTO3UhnnbaFzpLDbb8PjMuZcP/UZ8vJqm5FeA9qH3McaaSWhy/Lzq";
        // $temph2v = "$2y$10$6y9bfwVowGN7fpc.ZXL1/.Xq/3nAuok0bVLyToI6jSu0g672whhOC";
        // $temph3v = "$2y$10$i.OfoVO0N3t.WJsAFvjn6uVOjmZ3DPfN00ZcJlBxKca.1POvH2hxe"; 
        // $temph1v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";
        // $temph4v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";


        // if ($temph1 == $temph1v) {
        //     # code...
        // }

        // echo "<br> TEMPH 1 = ".$temph1;
        // echo "<br> TEMPH 2 = ".$temph2;
        // echo "<br> TEMPH 3 = ".$temph3;
        // echo "<br> TEMPH 4 = ".$temph4;


        // $church = DB::select("CALL sp_mst_church ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $church = DB::select("CALL sp_mst_church ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $verse = DB::select("CALL sp_chc_verse ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_verse = DB::select("CALL sp_chc_verse ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_church = DB::select("CALL sp_mst_church ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        // dd($statistic_church);
        $city = DB::select("CALL sp_mst_city ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        if (isset($church[0]->message) && isset($ethnic[0]->message) && isset($city[0]->message) && isset($ethnic[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_church[0]->message) && isset($statistic_city[0]->message) && isset($statistic_ethnic[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($verse); 
        return view('master.church.index', compact('data','church','verse','statistic_verse','statistic_church','city'));
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namechurch'   => 'required',
        //     'notechurch' => 'required',
        //     'prefixchurch' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');  
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namechurch'        =>  $request->namechurch,
        //     'notechurch'         =>  $request->notechurch
        // );

        // $church = DB::select("CALL sp_mst_church ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->id_city','$request->namechurch','$request->address','$request->ph1','$request->ph2','$request->email','$request->website','$request->contacthp','$request->contactmame','$request->pastorname','$request->pastorhp','$request->lat','$request->long','$request->image','$request->notechurch','','')");

        $church = DB::select("CALL sp_mst_church ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','$request->id_city','$request->namechurch','$request->address','$request->ph1','$request->ph2','$request->email','$request->website','$request->contacthp','$request->contactmame','$request->pastorname','$request->pastorhp','$request->lat','$request->long','$request->image','$request->notechurch','','','')");

        if (isset($church[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($request);
        // dd($temph1,$temph2,$temph3,$temph4,$id_user,$request->id_city,$request->namechurch,$request->address,$request->ph1,$request->ph2,$request->email,$request->website,$request->contacthp,$request->contactmame,$request->pastorname,$request->pastorhp,$request->lat,$request->long,$request->image,$request->notechurch);

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/church')->with(['success' => 'Data berhasil disimpan!']);
    }
 
    public function detail($id)
    {
        $data = [
            'judul' => "Master church",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');   
        $id_user = Auth::guard('admin')->user()->id_member;
        // $church = DB::select("CALL sp_mst_church ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $church = DB::select("CALL sp_mst_church ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($church);
        if (isset($church[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.church.detail', compact('data','church'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master church",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');  
        $id_user = Auth::guard('admin')->user()->id_member;
        // $church = DB::select("CALL sp_mst_church ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $church = DB::select("CALL sp_mst_church ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($church);
        if (isset($church[0]->message) && isset($selchurch[0]->message)) {
            return redirect('/logout_error');
        }
        return view('master.church.edit', compact('data','church','city'));
        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM church WHERE id_church=".$id);
        //     $data = DB::select("CALL sp_mst_church ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namechurch'   => 'required',
            'notechurch' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');  
        $id_user = Auth::guard('admin')->user()->id_member;
        
        $status = "";
        if($request->isactivated == "on"){
            $status = 1;
        }else{
            $status = 0;
        }
        // DB::select("UPDATE church SET namechurch='$request->namechurch',notechurch='$request->notechurch' WHERE id_church='$request->id'");
        $church = DB::select("CALL sp_mst_church ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','$request->id_city','$request->namechurch','$request->address','$request->phone1','$request->phone2','$request->email','$request->website','$request->contactpersonhp','$request->contactpersonname','$request->pastorname','$request->pastorhp','$request->latitude','$request->longitude','$request->image','$request->notechurch','','','$status')");

        if (isset($church[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/church')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM church WHERE id_church='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');  
        $id_user = Auth::guard('admin')->user()->id_member;
        $church = DB::select("CALL sp_mst_church ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
        if (isset($church[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/church')->with(['success' => 'Data berhasil dihapus!']);
    }
}
