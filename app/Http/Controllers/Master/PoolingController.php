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

class PoolingController extends Controller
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

    public function getData(Request $request)
    {
        if($request->ajax())
        {
            $data = DB::select("CALL sp_mst_pooling ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_pooling.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_pooling.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.pooling.index');
    }

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $data = [
            'judul' => "Master pooling",
        ];
        // $pooling = DB::select("CALL sp_mst_pooling ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $statistic_pooling = DB::select("CALL sp_mst_pooling ('sel_statistic','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");

        // dd($statistic_pooling);
        return view('master.pooling.index', compact('data','pooling','pooling','statistic_pooling'));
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
            $serach_pooling = DB::select("CALL sp_mst_pooling ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");

            if (isset($serach_pooling[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_pooling){

                foreach ($serach_pooling as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namepooling;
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
                                '<a href="'. url("pooling/detail/".$item->id_pooling).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namepooling.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notepooling.' </p>'.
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

    
    public function store(Request $request)
    {
        $this->validate($request, [
            'namepooling'   => 'required',
            'notepooling' => 'required',
            'prefixpooling' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namepooling'        =>  $request->namepooling,
        //     'notepooling'         =>  $request->notepooling
        // );

        // $prefixpooling = $request->prefixpooling;
        // dd($request);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser'); 
        DB::select("CALL sp_mst_pooling ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','$request->namepooling','$request->notepooling','$request->prefixpooling','','','','','','','','','','','','','','','')");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/region')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $data = [
            'judul' => "Master pooling",
        ];
        // $pooling = DB::select("CALL sp_mst_pooling ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($pooling);
        return view('master.pooling.detail', compact('data','pooling'));
    }

    public function edit($id)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;

        $data = [
            'judul' => "Master pooling",
        ];
        // $pooling = DB::select("CALL sp_mst_pooling ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // $region = DB::select("CALL sp_mst_region ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($pooling);
        return view('master.pooling.edit', compact('data','pooling'));


        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM pooling WHERE id_pooling=".$id);
        //     $data = DB::select("CALL sp_mst_pooling ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namepooling'   => 'required',
            'notepooling' => 'required',
            'prefixpooling' => 'required',
        ]);
        // dd("Sini");
        // $rules = array(
        //     'first_name'        =>  'required',
        //     'last_name'         =>  'required'
        // );

        // $error = Validator::make($request->all(), $rules);

        // if($error->fails())
        // {
        //     return response()->json(['errors' => $error->errors()->all()]);
        // }

        // $form_data = array(
        //     'namepooling'        =>  $request->namepooling,
        //     'notepooling'         =>  $request->notepooling
        // );
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->id_region);
        $status = "";
        if($request->isactivated == "on"){
            $status = 1;
        }else{
            $status = 0;
        }
        // DB::select("UPDATE pooling SET namepooling='$request->namepooling',notepooling='$request->notepooling' WHERE id_pooling='$request->id'");

        DB::select("CALL sp_mst_pooling ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','$request->namepooling','$request->notepooling','$request->prefixpooling','','','','','','','','','','','','','','','')");

        return redirect('/region')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // DB::select("DELETE FROM pooling WHERE id_pooling='$id'");
        $id_user = Auth::guard('admin')->user()->id_member;
        DB::select("CALL sp_mst_pooling ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        return redirect('/region')->with(['success' => 'Data berhasil dihapus!']);
    }
}
