<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DataTables;
use Session;
use Validator;
use Carbon\Carbon;
// use Illuminate\Support\Facades\Cache;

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
            $data = DB::select("CALL sp_mst_area ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
            // dd($data);
            return DataTables::of($data)
                    ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->id_area.'" class="edit btn btn-primary btn-sm">Edit</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit" id="'.$data->id_area.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('master.area.index');
    }

    public function index()
    {
        // dd(Auth::guard('admin')->user()->id_member);
        $data = [
            'judul' => "Master Area",
        ];
        // $area = DB::select("CALL sp_mst_area ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $area = DB::select("CALL sp_mst_area ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($area);
        return view('master.area.index', compact('data','area'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'namearea'   => 'required',
            'notearea' => 'required',
            'prefixarea' => 'required',
        ]);
        $id_user = Auth::guard('admin')->user()->id_member;

        $form_data = array(
            'namearea'        =>  $request->namearea,
            'notearea'         =>  $request->notearea
        );

        DB::select("CALL sp_mst_area ('ins','$id_user','','','','','','','','','','9','','$request->namearea',' $request->notearea','$request->prefixarea','','','','','','','','','','','','','','','')");

        // return response()->json(['success' => 'Data Added successfully.']);
        return redirect('/area')->with(['success' => 'Data berhasil disimpan!']);
    }

    public function detail($id)
    {
        $data = [
            'judul' => "News",
        ];
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $browser = Session::get('browser');
        $ip = Session::get('ip'); 
        $id_user = Auth::guard('admin')->user()->id_member;
        $news = DB::select("CALL sp_sch_news ('sel_one','$temph1','$temph2','$temph3','$temph4','$id_user','$ip','$browser','','','','$id','','','','','','','','','','','','','','','','','','','')");
        // dd($news);
        // return view('master.area.detail', compact('data','area'));
        return view('news.index', compact('news'));
    }

    public function edit($id)
    {
        $data = [
            'judul' => "Master Area",
        ];
        // $area = DB::select("CALL sp_mst_area ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        $area = DB::select("CALL sp_mst_area ('sel_one','','','','','','','','','','','','$id','','','','','','','','','','','','','','','','','','')");
        $region = DB::select("CALL sp_mst_region ('sel','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($area);
        return view('master.area.edit', compact('data','area','region'));


        // if(request()->ajax())
        // {
        // 	$id_user = Auth::guard('admin')->user()->id_member;
        //     // $data = DB::select("SELECT * FROM area WHERE id_area=".$id);
        //     $data = DB::select("CALL sp_mst_area ('det','$id_user','','','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        //     return response()->json(['result' => $data]);
        // }
    }

    public function update(Request $request)
    {

        $this->validate($request, [
            'namearea'   => 'required',
            'notearea' => 'required',
            'prefixarea' => 'required',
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
        //     'namearea'        =>  $request->namearea,
        //     'notearea'         =>  $request->notearea
        // );
        $id_user = Auth::guard('admin')->user()->id_member;
        // dd($request->id_region);

        // DB::select("UPDATE area SET namearea='$request->namearea',notearea='$request->notearea' WHERE id_area='$request->id'");
        DB::select("CALL sp_mst_area ('upd','$id_user','','','','','','','','','','$request->id','$request->id_region', '$request->namearea',' $request->notearea','$request->prefixarea','','','','','','','','','','','','','','','')");

        return redirect('/area')->with(['success' => 'Data berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sample_data  $sample_data
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // DB::select("DELETE FROM area WHERE id_area='$id'");
        $id_user = Auth::guard('admin')->user()->id_member;
        DB::select("CALL sp_mst_area ('del','$id_user','','','','','','','','','','$id','','','','','','','','','','','','','','','','','','','')");
        return redirect('/area')->with(['success' => 'Data berhasil dihapus!']);
    }
}
