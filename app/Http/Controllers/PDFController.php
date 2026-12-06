<?php
  
namespace App\Http\Controllers;
  
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;
use Illuminate\Support\Facades\DB;
  
class PDFController extends Controller
{
    public function index()
    {
        $pdfinfo    = collect(DB::select('CALL sp_qr ( ?, ?, "", "", "", "");',[
                        'sel',
                        '1'
                    ]))->first();
        
        $idqr    = $pdfinfo->id_qrcode;
        $tanggal = $pdfinfo->tanggal;
        $jam     = $pdfinfo->jam;
        $sesi    = $pdfinfo->sesi;
        $ket     = $pdfinfo->keterangan;
        $ison    = $pdfinfo->ison;

        $qrcode = base64_encode(QrCode::format('svg')->size(500)->errorCorrection('H')->generate($idqr."#".$tanggal."#".$jam."#".$sesi."#".$ket."#".$ison));

        $data = [
            'date'   => $tanggal,
            'jam'    => $jam,
            'sesi'   => $sesi,
            'ket'    => $ket,
            'qrcode' => $qrcode
        ];

        $pdf = PDF::loadView('qrcode.myPDF', $data);
    
        return $pdf->stream();
    }

    public function simpan(Request $request)
    {
        if($request->konfirmasi == "ON") {
            $ison = 1;
        }else {
            $ison = 0;
        } 

        //$saveqr    = collect(DB::select('CALL sp_qr ( ?, ?, ?, ?, ?, ?);',[
        $saveqr    = collect(DB::select("CALL sp_sch_qrcode  ( ?, '', '', '', '', '', '', '', '', '', '', 
        '', '', ?, ?, ?, ?, ?, ?, ?, ?, 
        ?, ?, ?, ?, ?, ?, ?, ?, ?, '');",[
                        'insert',
                        $request->id_eventnonregulartype,
                        $request->eventname,
                        $request->speaker,
                        $request->keterangan,
                        $request->tanggal,
                        $request->jam,
                        $request->dateto,
                        $request->hourto,
                        $request->insideoroutside,
                        $ison,
                        
                        $request->actualaddress,
                        $request->actualzip,
                        $request->actualcity,
                        $request->actualremarktoreachlocation,
                        
                        $request->landingpagetext,
                        $request->validscanfrom,
                        $request->validscanto
                        
                    ]))->first();
        
        if($saveqr->message == "Successfully inserted") {
            return redirect('/qrgenerator')->with('success', "Berhasil Menyimpan");
        }else {
            return redirect('/qrgenerator')->with('error', "Gagal Menyimpan");
        }
        
    }

    public function scanqr(Request $request)
    {
        $nama = "nama coba";

        $saveqr = collect(DB::select('CALL sp_qr ( ?, ?, ?, "", "", "");',[
                        'scan',
                        $request->id_qr,
                        $nama
                    ]))->first();
        
        if($saveqr->success == "1") {
            return json_encode([
                'status' => true,
            ]);
        }else {
            return json_encode([
                'status' => false,
            ]);
        }
        
    }

}