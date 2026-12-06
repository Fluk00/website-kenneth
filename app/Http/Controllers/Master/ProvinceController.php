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

class ProvinceController extends Controller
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
            $data = DB::select("CALL sp_mst_province ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_province.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_province.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.province.index');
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
            $serach_province = DB::select("CALL sp_mst_province ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");

            if (isset($serach_province[0]->message)) {
                return redirect('/logout_error');
            }


            if($serach_province){

                foreach ($serach_province as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->nameprovince;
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
                                '<a href="'. url("province/detail/".$item->id_province).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->nameprovince.'</p>'.
                                            '<p class="text-muted size-12">'.$item->noteprovince.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0">'.$item->createddate .'</p>'.
                                            '<p class="text-muted size-12">'.$stat .'</p>'.
                                        '</div>'.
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
            'nameprovince'   => 'required',
            'noteprovince' => 'required',
            'prefixprovince' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'nameprovince'        =>  $request->nameprovince,
        //     'noteprovince'         =>  $request->noteprovince
        // );

        // $prefixprovince = $request->prefixprovince;
        // dd($request);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;

        DB::select("CALL sp_mst_province ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_region','$request->nameprovince','$request->noteprovince','$request->prefixprovince','','','','','','','','','','','','','','','')");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/country')->with(['success' => 'Data berhasil disimpan!']);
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
            'judul' => "Master province",
        ];
        // $select_country = DB::select("CALL sp_mst_country ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $province = DB::select("CALL sp_mst_province ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $province = DB::select("CALL sp_mst_province ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($province);
        return view('master.province.detail', compact('data','province'));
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
            'judul' => "Master province",
        ];
        // $province = DB::select("CALL sp_mst_province ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $province = DB::select("CALL sp_mst_province ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // $region = DB::select("CALL sp_mst_region ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($province);
        return view('master.province.edit', compact('data','province'));


        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM province WHERE id_province=".$id);
        //     $data = DB::select("CALL sp_mst_province ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'nameprovince'   => 'required',
            'noteprovince' => 'required',
            'prefixprovince' => 'required',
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
        //     'nameprovince'        =>  $request->nameprovince,
        //     'noteprovince'         =>  $request->noteprovince
        // );
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->nameprovince);

        // DB::select("UPDATE province SET nameprovince='$request->nameprovince',noteprovince='$request->noteprovince' WHERE id_province='$request->id'");

        DB::select("CALL sp_mst_province ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->nameprovince','$request->noteprovince','$request->prefixprovince','','','','','','','','','','','','','','','','')");

        return redirect('/country')->with(['success' => 'Data berhasil diubah!']);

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
        // DB::select("DELETE FROM province WHERE id_province='$id'");
        $id_user = Auth::guard('admin')->user()->id_member;
        DB::select("CALL sp_mst_province ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        return redirect('/country')->with(['success' => 'Data berhasil dihapus!']);
    }
}
