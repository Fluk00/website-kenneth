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

class SectorController extends Controller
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
            $data = DB::select("CALL sp_mst_sector ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_sector.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_sector.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.sector.index');
    }

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $data = [
            'judul' => "Master sector",
        ];
        // $sector = DB::select("CALL sp_mst_sector ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $sector = DB::select("CALL sp_mst_sector ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $statistic_sector = DB::select("CALL sp_mst_sector ('sel_statistic','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");

        // dd($statistic_sector);
        return view('master.sector.index', compact('data','sector','sector','statistic_sector'));
    }

    public function search(Request $request){

        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip'); 


            $output="";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_sector = DB::select("CALL sp_mst_sector ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");

            if (isset($serach_sector[0]->message)) {
                return redirect('/logout_error');
            }


            if($serach_sector){

                foreach ($serach_sector as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namesector;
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
                                '<a href="'. url("sector/detail/".$item->id_sector).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namesector.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notesector.' </p>'.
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
            'namesector'   => 'required',
            'notesector' => 'required',
            'prefixsector' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namesector'        =>  $request->namesector,
        //     'notesector'         =>  $request->notesector
        // );

        // $prefixsector = $request->prefixsector;
        // dd($request);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');

        DB::select("CALL sp_mst_sector('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','$request->namesector','$request->notesector','$request->prefixsector','','','','','','','','','','','','','','','')");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/region')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master sector",
        ];
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        // $sector = DB::select("CALL sp_mst_sector ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $sector = DB::select("CALL sp_mst_sector ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($sector);
        return view('master.sector.detail', compact('data','sector'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master sector",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');	
        $id_user = Auth::guard('admin')->user()->id_member;
        // $sector = DB::select("CALL sp_mst_sector ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $sector = DB::select("CALL sp_mst_sector ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // $region = DB::select("CALL sp_mst_region ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($sector);
        return view('master.sector.edit', compact('data','sector'));


        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM sector WHERE id_sector=".$id);
        //     $data = DB::select("CALL sp_mst_sector ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namesector'   => 'required',
            'notesector' => 'required',
            'prefixsector' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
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
        //     'namesector'        =>  $request->namesector,
        //     'notesector'         =>  $request->notesector
        // );
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->id_region);

        // DB::select("UPDATE sector SET namesector='$request->namesector',notesector='$request->notesector' WHERE id_sector='$request->id'");

        DB::select("CALL sp_mst_sector ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','','$request->namesector','$request->notesector','$request->prefixsector','','','','','','','','','','','','','','','')");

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
        // DB::select("DELETE FROM sector WHERE id_sector='$id'");
        $id_user = Auth::guard('admin')->user()->id_member;
        $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip');
        DB::select("CALL sp_mst_sector ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        return redirect('/region')->with(['success' => 'Data berhasil dihapus!']);
    }
}
