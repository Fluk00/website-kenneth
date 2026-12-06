<?php
  
namespace App\Http\Controllers;
  
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redirect;
  
class SeatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        if (!Auth::guard('admin')->check() || !Session::get('temph1')) {
            return redirect('/login');
        }
    }
    public function simpan(Request $request)
    {

        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;


        $input = $request->seat;

        $find    = [",", "[", "]"];
        $replace = ["#", "", "#"];

        $seatfix = str_replace($find, $replace, $input);

        $saveseat = collect(DB::select('CALL sp_evt_seat(?, ?,?,?,?,?,?,?, "", "", "", ?, ?, ?, ?, ?, ?, ?, "", "", "", "", "", "", "", "", "", "", "", "", "")',[
                        'ins_reserve',
                        $temph1,
                        $temph2,
                        $temph3,
                        $temph4,
                        $id_user,
                        $ip,
                        $browser,
                        '9',
                        $seatfix,
                        '7',
                        'M123',
                        'Momo Geisha',
                        'S66',
                        'Konser Jazz'
                    ]))->first();
     
        return response()->json([
                    'success' => $saveseat->success,
                    'message' => $saveseat->message
                ]);
    }

    public function ambil(Request $request)
    {
        $temph1 = Session::get('temph1');
        $temph2 = Session::get('temph2');
        $temph3 = Session::get('temph3'); 
        $temph4 = Session::get('temph4');
        $ip = Session::get('ip'); 
        $browser = Session::get('browser');
        $id_user = Auth::guard('admin')->user()->id_member;

        $getseat = DB::select('CALL sp_evt_seat(?,?,?,?,?,?,?,?, "", "", "", ?, ?, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "")',[
                        'sel_reserve',
                        $temph1,
                        $temph2,
                        $temph3,
                        $temph4,
                        $id_user,
                        $ip,
                        $browser,
                        $request->idmember,
                        $request->idevent
                    ]);
        
        $id_seat  = "";
        $index_no = 0;

        $arrayseat = (array) $getseat;

        foreach ($arrayseat as $seat) {
            if ($index_no == 0) {
                $id_seat = $seat->id_seat;
            }else {
                $id_seat = $id_seat.",".$seat->id_seat;
            }
            $index_no++;
        }            

        $fixseat = "[" . trim($id_seat) . "]";
     
        return response()->json([
                    'seat' => $fixseat
                ]);
    }

}