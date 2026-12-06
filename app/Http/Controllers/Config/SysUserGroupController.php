<?php

namespace App\Http\Controllers\Config;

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

class SysUserGroupController extends Controller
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
            $data = DB::select("CALL sp_mst_country ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_country.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_country.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('config.sysusergroup.index');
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
            $serach_country = DB::select("CALL sp_mst_country ('search', '$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_country[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_country){

                foreach ($serach_country as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->namecountry;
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
                                '<a href="'. url("country/detail/".$item->id_country).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->namecountry.'</p>'.
                                            '<p class="text-muted size-12">'.$item->notecountry.' </p>'.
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
            'judul' => "Master country",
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

        // $country = DB::select("CALL sp_mst_country ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $country = DB::select("CALL sp_mst_country ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $province = DB::select("CALL sp_mst_province ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $select_country = DB::select("CALL sp_mst_country ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $select_province = DB::select("CALL sp_mst_province ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($select_country); 
        $statistic_city = DB::select("CALL sp_mst_city ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_country = DB::select("CALL sp_mst_country ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_province = DB::select("CALL sp_mst_province('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");

        // dd($city);
        if (isset($country[0]->message) || isset($city[0]->message) || isset($province[0]->message) || isset($compass[0]->message) || isset($statistic_city[0]->message) || isset($statistic_country[0]->message) || isset($statistic_province[0]->message) || isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        return view('config.sysusergroup.index', compact('data','country','city','province','compass','statistic_city','statistic_country','statistic_compass','statistic_province','select_country','select_province'));
    } 

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namecountry'   => 'required',
        //     'notecountry' => 'required',
        //     'prefixcountry' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namecountry'        =>  $request->namecountry,
        //     'notecountry'         =>  $request->notecountry
        // );

        $country = DB::select("CALL sp_mst_country ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id_country','$request->id_province','$request->namecountry','$request->notecountry','$request->prefixcountry','','','','','','','','','','','','','','','')");

        if (isset($country[0]->message)) {
            return redirect('/logout_error');
        }

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/country')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master country",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $country = DB::select("CALL sp_mst_country ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $country = DB::select("CALL sp_mst_country ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($country);
        if (isset($country[0]->message)) {
            return redirect('/logout_error');
        }
        return view('config.sysusergroup.detail', compact('data','country'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master country",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $country = DB::select("CALL sp_mst_country ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $country = DB::select("CALL sp_mst_country ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        $selcountry = DB::select("CALL sp_mst_country ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($country);

        if (isset($country[0]->message) && isset($selcountry[0]->message)) {
            return redirect('/logout_error');
        }
        return view('config.sysusergroup.edit', compact('data','country','selcountry'));
        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM country WHERE id_country=".$id);
        //     $data = DB::select("CALL sp_mst_country ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namecountry'   => 'required',
            'notecountry' => 'required',
            'prefixcountry' => 'required',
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

        // DB::select("UPDATE country SET namecountry='$request->namecountry',notecountry='$request->notecountry' WHERE id_country='$request->id'");
        $country = DB::select("CALL sp_mst_country ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_country','$request->id_province', '$request->namecountry',' $request->notecountry','$request->prefixcountry','','','','','','','','','','','','','','','$status')");

        if (isset($country[0]->message)) {
            return redirect('/logout_error');
        }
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
        // DB::select("DELETE FROM country WHERE id_country='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
            $browser = Session::get('browser'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $country = DB::select("CALL sp_mst_country ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
        if (isset($country[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/country')->with(['success' => 'Data berhasil dihapus!']);
    }
}
