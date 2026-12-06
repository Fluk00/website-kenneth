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

class HobbyController extends Controller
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
            $data = DB::select("CALL sp_mst_hobby ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_hobby.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_hobby.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.hobby.index');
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
            $serach_hobby = DB::select("CALL sp_mst_hobby ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");

            if (isset($serach_hobby[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_hobby){

                foreach ($serach_hobby as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namehobby;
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
                                '<a href="'. url("hobby/detail/".$item->id_hobby).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namehobby.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notehobby.' </p>'.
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
            'namehobby'   => 'required',
            'notehobby' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser');

        // dd($request);

        DB::select("CALL sp_mst_hobby ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->namehobby','$request->notehobby','','','','','','','','','','','','','','','')");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/education')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master hobby",
        ];

        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser');
        $hobby = DB::select("CALL sp_mst_hobby ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($hobby);
        return view('master.hobby.detail', compact('data','hobby'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master hobby",
        ];
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser');
        $hobby = DB::select("CALL sp_mst_hobby ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        return view('master.hobby.edit', compact('data','hobby'));

    }

    public function update(Request $request)
    {

        // $this->validate($request, [
        //     'namehobby'   => 'required',
        //     'notehobby' => 'required',
        //     'prefixhobby' => 'required',
        // ]);

        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser');

            $status = "";
        if($request->isactivated == "on"){
            $status = 1;
        }else{
            $status = 0;
        }

        $cek = DB::select("CALL sp_mst_hobby ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','','$request->namehobby','$request->notehobby','','','','','','','','','','','','','','','$status')");
        // dd($request->id);
        return redirect('/education')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM hobby WHERE id_hobby='$id'");
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser');

        DB::select("CALL sp_mst_hobby ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($id);
        return redirect('/education')->with(['success' => 'Data berhasil dihapus!']);
    }
}
