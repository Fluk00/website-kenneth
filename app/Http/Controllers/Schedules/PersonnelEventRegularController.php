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

class PersonnelEventRegularController extends Controller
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
    
    public function search(Request $request)
    {

        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $browser = Session::get('browser');
            $ip = Session::get('ip');

            $output = "";
            $id_user = Auth::guard('admin')->user()->id_member;
            $serach_personnel = DB::select("CALL sp_sch_qrcode_eventregular ('search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->search','','','','','','','','','','','','','','','','','','')");
            if (isset($serach_personnel[0]->message)) {
                return redirect('/logout_error');
            }
            // dd($serach_personnel);

            if ($serach_personnel) {

                foreach ($serach_personnel as $key => $item) {
                    $thumbnail = "";
                    $thumb = "";
                    $teks = $item->eventregularname;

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


                    $output .= '<li class="list-group-item">' .
                        '<a href="' . url("schedule/personnels/eventreg/detail/" . $item->id_qrcode) . '">' .
                        '<div class="row">' .
                        '<div class="col-auto">' .
                        '<div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">' .
                        $thumb .
                        '</div>' .
                        '</div>' .
                        '<div class="col align-self-center ps-0">' .
                        '<p class="text-color-theme mb-0">' . $item->eventregularname . '</p>' .
                        '<p class="text-muted size-12">' . $item->keterangan . ' </p>' .
                        '</div>' .
                        '<div class="col align-self-top text-end">' .
                        '<p class="mb-0">' . $item->insideoroutside . '</p>' .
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
            'judul' => "Master events",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip');
        // dd($ip); 
        // dd($filter = DB::select("CALL sp_mst_sector ('sel_statistic_active','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')"));

        // dd($temph1,$temph2,$temph3,$temph4,$id_user);
        // $temph1v = "$2y$10$HTO3UhnnbaFzpLDbb8PjMuZcP/UZ8vJqm5FeA9qH3McaaSWhy/Lzq";
        // $temph2v = "$2y$10$6y9bfwVowGN7fpc.ZXL1/.Xq/3nAuok0bVLyToI6jSu0g672whhOC";
        // $temph3v = "$2y$10$i.OfoVO0N3t.WJsAFvjn6uVOjmZ3DPfN00ZcJlBxKca.1POvH2hxe"; 
        // $temph1v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";
        // $temph4v = "$2y$10$Pi0M4LaN81Wzi1FS2/Nzv.SxcwJAH1JX7kaZhaafuJDIvgsZB60FC";


        // if ($temph1 == $temph1v) {
        //     # code...
        // }

        // $events = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $events = DB::select("CALL sp_sch_qrcode ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $news = DB::select("CALL sp_sch_news ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $pooling = DB::select("CALL sp_mst_pooling ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $compass = DB::select("CALL sp_mst_wind ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_sector = DB::select("CALL sp_mst_sector ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_events = DB::select("CALL sp_sch_qrcode ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_pooling = DB::select("CALL sp_mst_pooling ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $statistic_compass = DB::select("CALL sp_mst_wind ('sel_statistic','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($events);
        if (isset($events[0]->message) && isset($news[0]->message) && isset($pooling[0]->message) && isset($compass[0]->message) && isset($statistic_sector[0]->message) && isset($statistic_events[0]->message) && isset($statistic_pooling[0]->message) && isset($statistic_compass[0]->message)) {
            return redirect('/logout_error');
        }
        // dd($events);
        return view('schedules.events.index', compact('data','events','news','pooling','compass','statistic_sector','statistic_events','statistic_compass','statistic_pooling'));
    }

    public function add()
    {
        $data = [
            'judul' => "Master events",
        ];

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $events = DB::select("CALL sp_sch_qrcode ('sel_all','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($events);
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }
        $visprivacy = DB::select("CALL sp_chc_member ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $visreason = DB::select("CALL sp_sch_qrcode ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_role ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        // $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        return view('schedules.personnels.addeventreg', compact('data','visprivacy','visreason','vispriority'));
    }

    public function store(Request $request)
    {
        // dd($request);

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $username = Auth::guard('admin')->user()->username;
        $date = date('Ymd')."_";
        $second = date('his');

        $id_member_data = "";
        $id_role_data = "";

        for ($i=1; $i <= 5 ; $i++) { 
            $judul1 = 'id_member'.$i;
            $judul2 = 'id_role'.$i;
            $id_member_data .= $request->$judul1 . "#";
            $id_role_data .= $request->$judul2 . "#";
        }

        // $devotional = DB::select("CALL sp_sch_personnel ('insert_reg','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->status','','$request->id_visreason','$request->waktukunjungan','$request->catatan','','','','$id_role_data','$id_member_data','','','','','','','','','')");
        $devotional = DB::select("CALL sp_sch_personnel ('insert_reg','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_visreason','','','$request->waktukunjungan','$request->catatan','','','','$id_role_data','$id_member_data','','','','','','','','','')");
        
        // if (isset($devotional[0]->message)) {
        //     return redirect('/logout_error');
        // }


        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('schedule/personnels')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id_qrcode)
    {
        // dd("admin");
        $data = [
            'judul' => "Master events",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        // $events = DB::select("CALL sp_sch_qrcode ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $events = DB::select("CALL sp_sch_personnel ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");

        $data = DB::select("CALL sp_mst_eventregular ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");


        // dump($events);
        // $visprivacy = DB::select("CALL sp_chc_member ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $visreason = DB::select("CALL sp_sch_qrcode ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // $vispriority = DB::select("CALL sp_mst_role ('sel_all_dropdown_search','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump('cek param i11 = ' . $id);
        // dump('cek param i15 = ' . $request->waktukunjungan);
        // dump('cek param i16 = ' . $request->catatan);
        // dump('cek param i20 = ' . $id_role_data);
        // dump('cek param i21 = ' . $id_member_data);
        // dump('cek param i18 = ' . $request->timeto);
        // dump('cek param i19 = ' . $request->nameeventregular);
        // dump('cek param i20 = ' . $request->speaker);
        // dump('cek param i21 = ' . $request->description);
        // dump('cek param i22 = ' . $request->insideoroutside);
        // dump('cek param i23 = ' . $request->outsidelatitude);
        // dump('cek param i24 = ' . $request->outsidelongitude);
        // dump('cek param i25 = ' . $request->outsideaddress);
        // dd('cek param i26 = ' . $request->outsidezip);
        //  dd($events);

        // if (isset($events[0]->message)) {
        //     return redirect('/logout_error');
        // }


        return view('schedules.personnels.detail' ,compact('events', 'data'));
    }

    public function edit($id_qrcode)
    {
        //dd('edit');
        $data = [
            'judul' => "Master events",
        ];
        // dd(Auth::guard('admin')->user());
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;

        $data_edit = DB::select("CALL sp_sch_personnel ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");
        $events = DB::select("CALL sp_sch_personnel ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id_qrcode','','','','','','','','','','','','','','','','','','','')");
        // dump($data_edit);
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }
        $visprivacy = DB::select("CALL sp_chc_member ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $visreason = DB::select("CALL sp_sch_qrcode ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $vispriority = DB::select("CALL sp_mst_role ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        
        $city = DB::select("CALL sp_mst_city ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        $gender = DB::select("CALL sp_mst_gender ('sel_all_dropdown','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','','','','','','','','','','','','','','','','','','','')");
        // dump($data_edit);
        // dump($events);
        // dump('cek param i16 = ' . $request->catatan);
        // dump('cek param i20 = ' . $id_role_data);
        // dump('cek param i21 = ' . $id_member_data);
        // dump('cek param i18 = ' . $request->timeto);
        // dump('cek param i19 = ' . $request->nameeventregular);
        // dump('cek param i20 = ' . $request->speaker);
        // dump('cek param i21 = ' . $request->description);
        // dump('cek param i22 = ' . $request->insideoroutside);
        // dump('cek param i23 = ' . $request->outsidelatitude);
        // dump('cek param i24 = ' . $request->outsidelongitude);
        // dump('cek param i25 = ' . $request->outsideaddress);
        // dd('cek param i26 = ' . $request->outsidezip);
        //  dd($data_edit);
        return view('schedules.personnels.editeventreg', compact('data','visprivacy','visreason','city','gender','vispriority','data_edit'));
    }

    public function update(Request $request)
    {
        // dd('Update');
        $this->validate($request, [
            'id_visreason'   => 'required',
            'waktukunjungan' => 'required',
            'catatan' => 'required',
            'id_role_data' => 'required',
            'id_member_data' => 'required',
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
        // DB::select("UPDATE events SET nameevents='$request->nameevents',noteevents='$request->noteevents' WHERE id_events='$request->id'");
        // $events = DB::select("CALL sp upd_one ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$request->id','$request->id_events', '$request->nameevents',' $request->noteevents','$request->prefixevents','','','','','','','','','','','','','','','$status')");
        $events = DB::select("CALL sp upd_one ('upd','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_visreason','','','$request->waktukunjungan','$request->catatan','','','','$request->id_role_data','$request->id_member_data','','','','','','','','','')");
        // $devotional = DB::select("CALL sp_sch_personnel ('insert_reg','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','','$request->id_visreason','','','$request->waktukunjungan','$request->catatan','','','','$id_role_data','$id_member_data','','','','','','','','','')");

        // dump($events);
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('schedule/personnels')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM events WHERE id_events='$id'");
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $events = DB::select("CALL sp_sch_qrcode ('del','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        
        if (isset($events[0]->message)) {
            return redirect('/logout_error');
        }
        return redirect('/events')->with(['success' => 'Data berhasil dihapus!']);
    }
}
