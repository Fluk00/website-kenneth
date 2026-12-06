<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

use Illuminate\Support\Facades\Session;

class WelcomeController extends Controller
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
    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);

    }

    public function devotional($get_id)
    {

        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_nonloggeduser','ic1','ic2','ic3','ic4','1','','','','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $get_id]);
            // dump($devotional);
            return view('mydevotional', compact('devotional'));
        } else {
            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_loggeduser','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            return view('mydevotionallog', compact('devotional'));
        }
    }

    public function devotionalfooter(Request $request)
    {
        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_nonloggeduser','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            return view('mydevotional', compact('devotional'));
        } else {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';

            $devotional = DB::select("CALL sp_chc_devotional ('sel_now_loggeduser',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

            if (empty($devotional)) {
                $devotional = [(object)[
                    'id_devotional' => '',
                    'namedevotional' => 'Devotional',
                    'datedisplay' => date('Y-m-d'),
                    'verse' => '',
                    'versecontent' => '',
                    'description' => '',
                    'descriptionend1' => '',
                    'descriptionend2' => '',
                    'picturelink' => asset('assets/img/banner.jpg'),
                    'author' => '',
                    'authorpicture' => '',
                    'ctrread' => 0,
                    'ctrshare' => 0,
                    'ctrcomment' => 0,
                    'isbookmarked' => 0
                ]];
            }

            return view('mydevotionallog', compact('devotional'));
        }
    }

    // Untuk MyDevotional
    public function datedisplay(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';
            $selectedDate = $request->search;

            $devotional = DB::select("CALL sp_chc_devotional ('sel_one_bydate',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $selectedDate]);

            if ($devotional) {
                return response()->json($devotional[0]);
            }

            return response()->json(null);
        }
    }

    public function datedisplaytoday(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';

            $devotional = DB::select("CALL sp_chc_devotional ('sel_one_today',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

            if ($devotional) {
                return response()->json($devotional[0]);
            }

            return response()->json(null);
        }
    }

    public function topreading(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';

            $devotional = DB::select("CALL sp_chc_devotional ('sel_one_topreading',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

            if ($devotional) {
                return response()->json($devotional[0]);
            }

            return response()->json(null);
        }
    }

    public function topsharing(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';

            $devotional = DB::select("CALL sp_chc_devotional ('sel_one_topsharing',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

            if ($devotional) {
                return response()->json($devotional[0]);
            }

            return response()->json(null);
        }
    }

    public function mybookmarks(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';

            $bookmarks = DB::select("CALL sp_chc_devotional ('sel_mybookmark',?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser]);

            return response()->json($bookmarks);
        }
    }

    public function mybookmarkclick(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';
            $id_devotion = $request->id;

            $devotional = DB::select("CALL sp_chc_devotional ('sel_mybookmark_click',?,?,?,?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_devotion]);

            if ($devotional) {
                return response()->json($devotional[0]);
            }

            return response()->json(null);
        }
    }

    public function bookmark(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member ?? '1';
            $id_devotional = $request->id ?? $request->search;

            $result = DB::select("CALL sp_chc_devotional ('bookmark',?,?,?,?,?,?,?,'','','',?,'','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $id_devotional]);

            return response()->json([
                'success' => true,
                'result' => $result
            ]);
        }
    }


    // Untuk GuestDevotional
    public function datedisplayguest(Request $request)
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

            //$selectedDate = $request->search;
            //dump ('============');
            //dump ($selectedDate);

            $devotional = "";
            //dd( . $request->search);
            // dump ("CEKKKKKK " .  $request->search);
            /*
        if ($request->id_level) {
            $serach_member = DB::select("CALL sp_chc_member ('search_advance',?,?,?,?,?,?,?,'','','','',?,?,?,?,?,?,?,'','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $request->search, (string) $request->id_membertype, (string) $request->id_gender, (string) $request->id_blood, (string) $request->id_level, (string) $request->id_occupation, (string) $request->id_expertise]);
        } else {
            $serach_member = DB::select("CALL sp_chc_member ('search_simple',?,?,?,?,?,?,?,'','','','',?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user, (string) $ip, (string) $browser, (string) $request->search]);
            // dd("CEK");
        }
        */

            // $devotional = DB::select("CALL sp_chc_devotional ('sel_one_bydate','ic1','ic2','ic3','ic4','1','','','','','','$selectedDate','','','','','','','','','','','','','','','','','','','')");

            // $devotional = DB::select("CALL sp_chc_devotional ('sel_one_bydate','ic1','ic2','ic3','ic4','1','','','','','','$request->search','','','','','','','','','','','','','','','','','','','')");
            // dump($devotional);


            if ($devotional) {
                // // Menyimpan data devotional ke dalam variabel untuk memudahkan pembacaan
                // $id_devotional = $devotional[0]->id_devotional;
                // $namedevotional = $devotional[0]->namedevotional;
                // $datedisplay = $devotional[0]->datedisplay;
                // $verse = $devotional[0]->verse;
                // $versecontent = $devotional[0]->versecontent;
                // $description = $devotional[0]->description;
                // $descriptionend1 = $devotional[0]->descriptionend1;
                // $descriptionend2 = $devotional[0]->descriptionend2;
                // $picturelink = $devotional[0]->picturelink;
                // $author = $devotional[0]->author;

                //$output .= '<p style="display:;" id = "temp_id_devotional" class="text-muted size-12">' . 'JUDUL BARU DARI CONTROLLER' . ' </p>';
                $output .= '<p style="display:none;" id = "temp_id_devotional" class="text-muted size-12">' . $devotional[0]->id_devotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_namedevotional" class="text-muted size-12">' . $devotional[0]->namedevotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_datedisplay" class="text-muted size-12">' . $devotional[0]->datedisplay . ' </p>';
                $output .= '<p style="display:none;" id = "temp_versecontent" class="text-muted size-12">' . $devotional[0]->versecontent . ' </p>';
                $output .= '<p style="display:none;" id = "temp_verse" class="text-muted size-12">' . $devotional[0]->verse . ' </p>';
                $output .= '<p style="display:none;" id = "temp_description" class="text-muted size-12">' . $devotional[0]->description . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend1" class="text-muted size-12">' . $devotional[0]->descriptionend1 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend2" class="text-muted size-12">' . $devotional[0]->descriptionend2 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_picturelink" class="text-muted size-12">' . $devotional[0]->picturelink . ' </p>';
                $output .= '<p style="display:none;" id = "temp_author" class="text-muted size-12">' . $devotional[0]->author . ' </p>';
                $output .= '<p style="display:none;" id = "temp_authorpicture" class="text-muted size-12">' . $devotional[0]->authorpicture . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrread" class="text-muted size-12">' . $devotional[0]->ctrread . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrshare" class="text-muted size-12">' . $devotional[0]->ctrshare . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrcomment" class="text-muted size-12">' . $devotional[0]->ctrcomment . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createdby" class="text-muted size-12">' . $devotional[0]->createdby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createddate" class="text-muted size-12">' . $devotional[0]->createddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updatedby" class="text-muted size-12">' . $devotional[0]->updatedby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updateddate" class="text-muted size-12">' . $devotional[0]->updateddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isused" class="text-muted size-12">' . $devotional[0]->isused . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isactivated" class="text-muted size-12">' . $devotional[0]->isactivated . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isbookmarked" class="text-muted size-12">' . $devotional[0]->isbookmarked . ' </p>';


                return Response($output);
            } else {
                $output .= '<p style="display:;" id = "temp_id_devotional" class="text-muted size-12">77777</p>';

                return Response("");
            }
        }
    }

    public function datedisplaytodayguest(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');

            $output = "";
            // $id_user = Auth::guard('admin')->user()->id_member;
            // $selectedDate = $request->i11;

            $devotional = "";

            // $devotional = DB::select("CALL sp_chc_devotional ('sel_one_today','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dump($devotional);

            if ($devotional) {
                $output .= '<p style="display:none;" id = "temp_id_devotional" class="text-muted size-12">' . $devotional[0]->id_devotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_namedevotional" class="text-muted size-12">' . $devotional[0]->namedevotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_datedisplay" class="text-muted size-12">' . $devotional[0]->datedisplay . ' </p>';
                $output .= '<p style="display:none;" id = "temp_versecontent" class="text-muted size-12">' . $devotional[0]->versecontent . ' </p>';
                $output .= '<p style="display:none;" id = "temp_verse" class="text-muted size-12">' . $devotional[0]->verse . ' </p>';
                $output .= '<p style="display:none;" id = "temp_description" class="text-muted size-12">' . $devotional[0]->description . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend1" class="text-muted size-12">' . $devotional[0]->descriptionend1 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend2" class="text-muted size-12">' . $devotional[0]->descriptionend2 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_picturelink" class="text-muted size-12">' . $devotional[0]->picturelink . ' </p>';
                $output .= '<p style="display:none;" id = "temp_author" class="text-muted size-12">' . $devotional[0]->author . ' </p>';
                $output .= '<p style="display:none;" id = "temp_authorpicture" class="text-muted size-12">' . $devotional[0]->authorpicture . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrread" class="text-muted size-12">' . $devotional[0]->ctrread . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrshare" class="text-muted size-12">' . $devotional[0]->ctrshare . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrcomment" class="text-muted size-12">' . $devotional[0]->ctrcomment . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createdby" class="text-muted size-12">' . $devotional[0]->createdby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createddate" class="text-muted size-12">' . $devotional[0]->createddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updatedby" class="text-muted size-12">' . $devotional[0]->updatedby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updateddate" class="text-muted size-12">' . $devotional[0]->updateddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isused" class="text-muted size-12">' . $devotional[0]->isused . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isactivated" class="text-muted size-12">' . $devotional[0]->isactivated . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isbookmarked" class="text-muted size-12">' . $devotional[0]->isbookmarked . ' </p>';


                return Response($output);
            } else {
                $output .= '<p style="display:;" id = "temp_id_devotional" class="text-muted size-12">77777</p>';

                return Response("");
            }
        }
    }

    public function topreadingguest(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');

            $output = "";
            // $id_user = Auth::guard('admin')->user()->id_member;
            // $selectedDate = $request->i11;

            $devotional = "";

            // $devotional = DB::select("CALL sp_chc_devotional ('sel_one_topreading','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($devotional);

            if ($devotional) {
                $output .= '<p style="display:none;" id = "temp_id_devotional" class="text-muted size-12">' . $devotional[0]->id_devotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_namedevotional" class="text-muted size-12">' . $devotional[0]->namedevotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_datedisplay" class="text-muted size-12">' . $devotional[0]->datedisplay . ' </p>';
                $output .= '<p style="display:none;" id = "temp_versecontent" class="text-muted size-12">' . $devotional[0]->versecontent . ' </p>';
                $output .= '<p style="display:none;" id = "temp_verse" class="text-muted size-12">' . $devotional[0]->verse . ' </p>';
                $output .= '<p style="display:none;" id = "temp_description" class="text-muted size-12">' . $devotional[0]->description . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend1" class="text-muted size-12">' . $devotional[0]->descriptionend1 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend2" class="text-muted size-12">' . $devotional[0]->descriptionend2 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_picturelink" class="text-muted size-12">' . $devotional[0]->picturelink . ' </p>';
                $output .= '<p style="display:none;" id = "temp_author" class="text-muted size-12">' . $devotional[0]->author . ' </p>';
                $output .= '<p style="display:none;" id = "temp_authorpicture" class="text-muted size-12">' . $devotional[0]->authorpicture . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrread" class="text-muted size-12">' . $devotional[0]->ctrread . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrshare" class="text-muted size-12">' . $devotional[0]->ctrshare . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrcomment" class="text-muted size-12">' . $devotional[0]->ctrcomment . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createdby" class="text-muted size-12">' . $devotional[0]->createdby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createddate" class="text-muted size-12">' . $devotional[0]->createddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updatedby" class="text-muted size-12">' . $devotional[0]->updatedby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updateddate" class="text-muted size-12">' . $devotional[0]->updateddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isused" class="text-muted size-12">' . $devotional[0]->isused . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isactivated" class="text-muted size-12">' . $devotional[0]->isactivated . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isbookmarked" class="text-muted size-12">' . $devotional[0]->isbookmarked . ' </p>';


                return Response($output);
            } else {
                $output .= '<p style="display:;" id = "temp_id_devotional" class="text-muted size-12">77777</p>';

                return Response("");
            }
        }
    }

    public function topsharingguest(Request $request)
    {
        if ($request->ajax()) {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');

            $output = "";
            // $id_user = Auth::guard('admin')->user()->id_member;
            // $selectedDate = $request->i11;

            $devotional = "";

            // $devotional = DB::select("CALL sp_chc_devotional ('sel_one_topsharing','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($devotional);

            if ($devotional) {
                $output .= '<p style="display:none;" id = "temp_id_devotional" class="text-muted size-12">' . $devotional[0]->id_devotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_namedevotional" class="text-muted size-12">' . $devotional[0]->namedevotional . ' </p>';
                $output .= '<p style="display:none;" id = "temp_datedisplay" class="text-muted size-12">' . $devotional[0]->datedisplay . ' </p>';
                $output .= '<p style="display:none;" id = "temp_versecontent" class="text-muted size-12">' . $devotional[0]->versecontent . ' </p>';
                $output .= '<p style="display:none;" id = "temp_verse" class="text-muted size-12">' . $devotional[0]->verse . ' </p>';
                $output .= '<p style="display:none;" id = "temp_description" class="text-muted size-12">' . $devotional[0]->description . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend1" class="text-muted size-12">' . $devotional[0]->descriptionend1 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_descriptionend2" class="text-muted size-12">' . $devotional[0]->descriptionend2 . ' </p>';
                $output .= '<p style="display:none;" id = "temp_picturelink" class="text-muted size-12">' . $devotional[0]->picturelink . ' </p>';
                $output .= '<p style="display:none;" id = "temp_author" class="text-muted size-12">' . $devotional[0]->author . ' </p>';
                $output .= '<p style="display:none;" id = "temp_authorpicture" class="text-muted size-12">' . $devotional[0]->authorpicture . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrread" class="text-muted size-12">' . $devotional[0]->ctrread . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrshare" class="text-muted size-12">' . $devotional[0]->ctrshare . ' </p>';
                $output .= '<p style="display:none;" id = "temp_ctrcomment" class="text-muted size-12">' . $devotional[0]->ctrcomment . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createdby" class="text-muted size-12">' . $devotional[0]->createdby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_createddate" class="text-muted size-12">' . $devotional[0]->createddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updatedby" class="text-muted size-12">' . $devotional[0]->updatedby . ' </p>';
                $output .= '<p style="display:none;" id = "temp_updateddate" class="text-muted size-12">' . $devotional[0]->updateddate . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isused" class="text-muted size-12">' . $devotional[0]->isused . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isactivated" class="text-muted size-12">' . $devotional[0]->isactivated . ' </p>';
                $output .= '<p style="display:none;" id = "temp_isbookmarked" class="text-muted size-12">' . $devotional[0]->isbookmarked . ' </p>';


                return Response($output);
            } else {
                $output .= '<p style="display:;" id = "temp_id_devotional" class="text-muted size-12">77777</p>';

                return Response("");
            }
        }
    }

    public function mycard()
    {
        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check()) {
            return redirect('login');
        } else {
            $temph1 = Session::get('temph1');
            $temph2 = Session::get('temph2');
            $temph3 = Session::get('temph3');
            $temph4 = Session::get('temph4');
            $ip = Session::get('ip');
            $browser = Session::get('browser');
            $id_user = Auth::guard('admin')->user()->id_member;

            $data = DB::select("CALL sp_chc_member ('sel_mycard',?,?,?,?,?,'','','','','','','','','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $id_user]);
            //dd($data);
            if (isset($data[0]->message)) {
                return redirect('/logout_error');
            }
            return view('mycard', compact('data'));
        }
    }
}
