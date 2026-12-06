<?php

namespace App\Http\Controllers\Schedules;

use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class NewsController extends Controller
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

    // public function __construct()
    // {
    //     $this->middleware('auth:admin');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    
    public function __construct()
    {
        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            return redirect('/login');
        }


    }

    public function getData(Request $request)
    {
        if($request->ajax())
        {
            $data = DB::select("CALL sp_sch_news ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_news.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_news.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('schedules.news.index');
    }

    public function filter(Request $request){
        // dd("ok");
        if($request->ajax()){
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3'); 
            $temph4 = Session::get('temph4'); 
            $browser = Session::get('browser');
            $ip = Session::get('ip');


            $sp = "sp_mst_".$request->filter;
            $sel = "sel_statistic_".$request->data;

            if ($request->data == "inactived") {
                $sel = "sel_statistic_".substr($request->data,0, -1);
            }
            


            $name = "name".$request->filter;
            $id = "id_".$request->filter;
            $note = "note".$request->filter;
            // $name = "name".$request->filter;

            if($request->filter == 'verse'){
                $sp = "sp_chc_".$request->filter;  
                $name = $request->filter;
                $id = "id_".$request->filter;
                $note = $request->filter."content";              
            }

            if($request->filter == 'marriage'){
                $sp = "sp_mst_status".$request->filter;  
                $name = "namestatus".$request->filter;
                $id = "id_status".$request->filter;
                $note = "notestatus".$request->filter;             
            }

            if($request->filter == 'family'){
                $sp = "sp_mst_status".$request->filter;  
                $name = "namestatus".$request->filter;
                $id = "id_status".$request->filter;
                $note = "notestatus".$request->filter;             
            }
            $output="";
            // echo($sp);
            $id_user = Auth::guard('admin')->user()->id_member;
            $filter = DB::select("CALL ".$sp." ('$sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
            if (isset($filter[0]->message)) {
                return redirect('/logout_error');
            }

            //     echo $sel;
            // echo $sp;
            if($filter){
                foreach ($filter as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->$name;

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

                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url($request->filter."/detail/".$item->$id).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->$name.'</p>'.
                                            '<p class="text-muted size-12">'.$item->$note.' </p>'.
                                        '</div>'.
                                        '<div class="col align-self-top text-end">'.
                                            '<p class="mb-0 size-12">'.$item->createddate .'</p>'.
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

                // response()->json(['result' => $output, 'filter' => $request->filter]);
                return Response($output);

           }
        }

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
            $serach_news = DB::select("CALL sp_sch_news ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_news[0]->message)) {
                return redirect('/logout_error');
            }

            if($serach_news){

                foreach ($serach_news as $key => $item) {
                    $thumbnail = "";
                    $thumb="";
                    $teks = $item->title;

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

                    
                    $output.='<li class="list-group-item">'.
                                '<a href="'. url("schedule/news/detail/".$item->id_news).'">'.
                                    '<div class="row">'.
                                        '<div class="col-auto">'.
                                            '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">'.
                                                  $thumb.                            
                                            '</div>'.
                                        '</div>'.
                                        '<div class="col align-self-center ps-0">'.
                                            '<p class="text-color-theme mb-0">'.$item->title.'</p>'.
                                            '<p class="text-muted size-12">'.$item->content.' </p>'.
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
            'judul' => "Master news",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');

        $news = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_sector = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_news = DB::select("CALL sp_sch_news ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_pooling = DB::select("CALL sp_mst_pooling ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($news);
        if (isset($news[0]->message) && isset($news[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_news[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($news);
        return view('schedules.news.index', compact('data','news','news','pooling','compass','statistic_sector','statistic_news','statistic_compass','statistic_pooling'));
    }

    public function add()
    {
        $data = [
            'judul' => "Master news",
        ];
        // dd(Auth::guard('admin')->user());
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $eventnonregular = DB::select("CALL sp_mst_eventnonregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $locationroom = DB::select("CALL sp_mst_locationroom ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($eventnonregular);
        return view('schedules.news.add', compact('data','eventnonregular','locationroom','city'));
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'namenews'   => 'required',
        //     'notenews' => 'required',
        //     'prefixnews' => 'required',
        // ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;

        // $form_data = array(
        //     'namenews'        =>  $request->namenews,
        //     'notenews'         =>  $request->notenews
        // );


        // $news = DB::select("CALL sp_sch_news ('ins','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','$request->datedisplay','$request->namenews','$request->verse','$request->versecontent','$request->description','$request->descriptionend1','$request->descriptionend2','$request->picturelink','$request->author','$request->authorpicture','$request->createdby','','','','','','')");

        if (isset($news[0]->message)) {
            return redirect('/logout_error');
        }
        

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/news')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "Master news",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $news = DB::select("CALL sp_sch_news ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($news);
        if (isset($news[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.news.detail', compact('data','news'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master news",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $news = DB::select("CALL sp_sch_news ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        $selnews = DB::select("CALL sp_sch_news ('sel','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($news);

        if (isset($news[0]->message) && isset($selnews[0]->message)) {
            return redirect('/logout_error');
        }
        return view('schedules.news.edit', compact('data','news','selnews'));
        // if(request()->ajax())
        // {
        //  $id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM news WHERE id_news=".$id);
        //     $data = DB::select("CALL sp_sch_news ('det','$id_user','$ip','$browser','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namenews'   => 'required',
            'notenews' => 'required',
            'prefixnews' => 'required',
        ]);
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->isactivated);
        $status = "";
        if($request->isactivated == "on"){
            $status = 1;
        }else{
            $status = 0;
        }
        // DB::select("UPDATE news SET namenews='$request->namenews',notenews='$request->notenews' WHERE id_news='$request->id'");
        $news = DB::select("CALL sp_sch_news ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_news', '$request->namenews',' $request->notenews','$request->prefixnews','','','','','','','','','','','','','','','$status')");

        if (isset($news[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/news')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM news WHERE id_news='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $news = DB::select("CALL sp_sch_news ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
        if (isset($news[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/news')->with(['success' => 'Data berhasil dihapus!']);
    }
}
