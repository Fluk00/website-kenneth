<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Admin as AdminModel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

use Illuminate\Support\Str;
use App\Mail\SendResetPassword;
use function PHPSTORM_META\map;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\RegisterRequest;
use Laravel\Socialite\Facades\Socialite;



class LoginController extends Controller
{
    public function __construct()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/beranda');
        }
        $this->middleware('guest')->except('logout');
        $this->middleware('guest:admin')->except('logout');
        $this->middleware('guest:user')->except('logout');
    }

    public function logout()
    {
        // $logout = DB::select('call mobile_sp_auth(?, "", "", "", ?, ?, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "")',[
        //             'logout',
        //             $request->temph4,
        //             $request->id_user
        //         ]);
        // 5 Des 2026: sesi sudah habis -> tidak ada user, langsung bersihkan sesi dan ke halaman login
        if (!Auth::guard('admin')->check()) {
            if (Auth::guard('user')->check()) { Auth::guard('user')->logout(); }
            try { request()->session()->invalidate(); request()->session()->regenerateToken(); } catch (\Throwable $e) {}
            return redirect('login');
        }
        $id_member = Auth::guard('admin')->user()->id_member;
        $hash4 = Hash::make(Auth::guard('admin')->user()->password);
        $logout = DB::select("CALL sp_login ('logout','','','',?,?,'','','','','','','','','','','','','','','','','','','','','','','','','')", [(string) $hash4, (string) $id_member]);

        if (!$logout) {
            // return response([
            //     'status' => '200',
            //     'message' => 'berhasil logout'
            // ], 200);
            if (Auth::guard('admin')->check()) {
                Auth::guard('admin')->logout();
                return redirect('/');
            }
            if (Auth::guard('user')->check()) {
                Auth::guard('user')->logout();
                return redirect('login/user');
            }
            Auth::logout();
            return redirect('/');
        } else {
            return response([
                'status' => '422',
                'message' => 'gagal logout'
            ], 422);
        }
    }

    public function showLoginForm()
    {
        $devotional = DB::select("CALL sp_chc_devotional ('sel_now_loginpage','ic1','ic2','ic3','ic4','1','','','','','','13','','','','','','','','','','','','','','','','','','','')");
        // dump($devotional);
        return view('auth.login', ['url' => 'admin'], compact('devotional'));
    }

    public function devotional()
    {
        $devotional = DB::select("CALL sp_chc_devotional ('sel_now_today','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
        // dd($devotional);
        return view('devotional', compact('devotional'));
    }

    public function showAdminLoginForm()
    {

        $devotional = DB::select("CALL sp_chc_devotional ('sel_now','ic1','ic2','ic3','ic4','1','','','','','','','','','','','','','','','','','','','','','','','','','')");
        return view('auth.login1', ['url' => 'admin'], compact('devotional'));
    }

    public function forget()
    {
        return view('auth.forget');
    }

    public function adminLogin(Request $request)
    {
        // 4 Des 2026: jangan kembali ke dashboard lama lewat url.intended (/index, /home, /user)
        $__int = (string) parse_url((string) session('url.intended', ''), PHP_URL_PATH);
        if ($__int !== '' && preg_match('#/(index|home|user)/?$#', $__int)) { session()->forget('url.intended'); }
        $this->validate($request, [
            'username'   => 'required',
            'password' => 'required'
        ]);
        // $temph4

       
        if (Auth::guard('admin')->attempt(['username' => $request->username, 'password' => $request->password], $request->get('remember'))) {
            $user = Auth::guard('admin')->user();
            // cache tampilan baru (foto & mode gelap) dibaca ulang untuk sesi login ini
            Session::forget(['v2_foto', 'v2_gelap']);
            $version = collect(DB::select("CALL sp_login (?,'','','','','','','','','',?,'','','','','','','','','','','','','','','','','','','','')", [
                'sel_version',
                (string) ($user->id_user ?? $user->id_member), // 5 Des 2026 (Sir Ivan): i11 = id_user, supaya namechurch ikut keluar
            ]))->first();
            if (!$version) {
                // pengaman: bila sel_version dengan i11 tidak mengembalikan baris, pakai panggilan lama agar login tetap jalan
                $version = collect(DB::select("CALL sp_login (?,'','','','','','','','','','','','','','','','','','','','','','','','','','','','','','')", ['sel_version']))->first();
            }
            // 5 Des 2026: simpan nama & id gereja untuk dipakai halaman lain (mis. ins_member i10). Cek isi lewat log, bukan dd().
            Session::put('namechurch', $version->namechurch ?? null);
            Session::put('id_church', $version->id_church ?? null);
            // SEMENTARA (hapus setelah dicek): catat kolom hasil sel_version ke file kecil terpisah, tanpa password/hash
            try {
                @file_put_contents(storage_path('logs/cek_sel_version_20261205.log'), date('Y-m-d H:i:s') . ' ' . json_encode(['user' => $user->username, 'kolom' => array_keys((array) $version), 'namechurch' => $version->namechurch ?? null, 'id_church' => $version->id_church ?? null]) . PHP_EOL, FILE_APPEND);
            } catch (\Throwable $e) {}

            //dd($version);

            $temph1 = Hash::make($version->valueversion);
            $temph2 = Hash::make($user->id_member);
            $temph3 = Hash::make($user->username);
            $temph4 = Hash::make($user->password);
            $browser = request()->userAgent();
            $ip = $request->ip();
            $namechurch = $version->namechurch;

            Session::put('temph1', $temph1);
            Session::put('temph2', $temph2);
            Session::put('temph3', $temph3);
            Session::put('temph4', $temph4);
            Session::put('browser', $browser);
            Session::put('ip', $ip);
            Session::put('namechurch', $namechurch);

            $params['id_user']        = $user->id_member;
            $params['email']          = $user->username;
            $params['phone']          = $user->phone_client;
            $params['address']        = $user->address_client;
            $params['address_google'] = $user->address_google;
            $params['latitude']       = $user->latitude;
            $params['longitude']      = $user->longitude;
            $params['bankname']       = $user->bankname;
            $params['bankbranch']     = $user->bankbranch;
            $params['bankaccnumber']  = $user->bankaccnumber;
            $params['bankaccholder']  = $user->bankaccholder;
            $params['photo']          = $user->photo;
            $params['versi']          = $version->valueversion;
            $params['hash1']          = $temph1;
            $params['hash2']          = $temph2;
            $params['hash3']          = $temph3;
            $params['hash4']          = $temph4;
            $params['category']       = 'client info';

            // $setlogin = DB::select('call mobile_sp_auth(?, ?, ?, ?, ?, ?, "", "", "", "", "", ?, ?, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "")',[
            //                 'setlogin',
            //                 $temph1,
            //                 $temph2,
            //                 $temph3,
            //                 $temph4,
            //                 $user->id_member,
            //                 $user->email_client,
            //                 $version->valueversion
            //             ]);

            $setlogin = DB::select("CALL sp_login ('set_login',?,?,?,?,?,'','','','','',?,?,'','','','','','','','','','','','','','','','','','')", [(string) $temph1, (string) $temph2, (string) $temph3, (string) $temph4, (string) $user->id_member, (string) $user->username, (string) $version->valueversion]);

            // dd ($setlogin);
            // Baris balasan bisa tidak punya kolom alerttype (mis. penolakan dari sp_login): jangan sampai error 500
            $alerttype = isset($setlogin[0]) ? ($setlogin[0]->alerttype ?? null) : null;

            if ($alerttype == 1 && $alerttype !== null) {
                return redirect()->intended('/beranda')->with([
                    'alerttype' => 1,
                    'alertmessage' => 'Alert Type: ' . $setlogin[0]->alerttype . ' So, Call pop up 1 with Message:' . $setlogin[0]->alertmessage
                ]);
            } else if ($alerttype == 2) {
                return redirect()->intended('/beranda')->with([
                    'alerttype' => 2,
                    'alertmessage' => 'Alert Type: ' . $setlogin[0]->alerttype . ' So, Call pop up 2 with Message:' . $setlogin[0]->alertmessage
                ]);
            } else if ($alerttype == 3) {
                return redirect()->intended('/beranda')->with([
                    'alerttype' => 3,
                    'alertmessage' => 'Alert Type: ' . $setlogin[0]->alerttype . ' So, Call pop up 3 with Message:' . $setlogin[0]->alertmessage
                ]);
            }

            if (!$setlogin) {
                // return response([
                //     'status' => '200',
                //     'message' => 'berhasil login', 'data' => $params
                // ], 200);
                return redirect()->intended('/beranda');
            } else {
                // return response([
                //     'status' => '422',
                //     'message' => 'gagal login'
                // ], 422);
                // sp_login menolak (mis. akun dinonaktifkan): keluarkan lagi sesi yang sudah terbuka oleh attempt()
                $pesan = trim((string) ($setlogin[0]->alertmessage ?? $setlogin[0]->message ?? ''));
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect('/login')->with(['error' => $pesan !== '' ? $pesan : 'Data tidak ditemukan silahkan hibungi admin !']);
            }
            // dd('ok');

        }

        // $logininvalid = DB::select('call mobile_sp_auth(?, "", "", "", ?, "", "", "", "", "", "", ?, "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "")',[
        //                     'loginvalid',
        //                     Hash::make($request->password),
        //                     $user->email_client
        //                 ]);
        $logininvalid = DB::select("CALL sp_login ('log_invalid','','','',?,'','','','','','',?,'','','','','','','','','','','','','','','','','','','')", [Hash::make((string) $request->password), (string) $request->username]);

        // return response([
        //     'status' => '404',
        //     'message' => 'akun tidak ditemukan'
        // ], 404);

        // dd(AdminModel::get());
        // return back()->withInput($request->only('email', 'remember'));
        return redirect('/login')->with(['error' => 'Data tidak ditemukan silahkan hibungi admin !']);
    }

    public function showUsersLoginForm()
    {
        return view('auth.login', ['url' => 'user']);
    }

    public function userLogin(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('user')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {

            return redirect()->intended('/user');
        }
        return back()->withInput($request->only('email', 'remember'));
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        try {
            // echo "Masuk";
            $user = Socialite::driver('google')->user();
            $findUser = DB::table('chc_member')
                ->where('google_id', $user->id)->first();
            // dd($findUser);
            if (!$findUser) {
                // session()->flash('error', 'Data tidak ditemukan silahkan hibungi admin !');
                return redirect('/login')->with(['error' => 'Data tidak ditemukan silahkan hibungi admin !']);
            } else {
                $params['id_user'] = $findUser->id_member;
                $params['username'] = $findUser->username;
                // $params['category'] = 'client';
                $params['status'] = 'sukses';
                // SysLog::insertLog($params);
                Auth::guard('admin')->loginUsingId($findUser->id_member);
                // if (!$findUser->address_client) {
                //     session()->flash('nothing', 'silahkan lengkapi profil Anda dahulu !');
                // }
            }

            return redirect()->intended('beranda')->with('success', 'Anda telah login menggunakaan akun gmail');
        } catch (\Throwable $th) {
            // echo "Kesini";
            return redirect('/login')->with(['error' => 'Data tidak ditemukan silahkan hibungi admin !']);
            // return response()->json( [
            //     'status' => false,
            //     'message' =>$th->getMessage()
            // ]);
        }
    }
}
