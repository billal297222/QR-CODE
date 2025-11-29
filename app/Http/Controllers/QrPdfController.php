<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class QrPdfController extends Controller
{

   public function showQr()
{
    $qrData = "https://yourwebsite.com/user/12345";

    $qrCode = QrCode::format('svg')->size(200)->generate($qrData);

    return view('qrpage', compact('qrCode', 'qrData'));
}

    public function downloadQrPdf()
    {
        $qrData = "https://yourwebsite.com/user/12345";

        $svg = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->generate($qrData);

        $qrCode = base64_encode($svg);

        $pdf = Pdf::loadView('qrpdf', compact('qrCode', 'qrData'));

        return $pdf->download('qr-code.pdf');
    }
}



// jodi 200-300 pdf er QR code generate korte hoy and sob gula ek sthe one click e download hoy taile queue use kore kore sob gula pdf e ek ti folder e rekhe zip kore
// download kora jabe. eta kora jabe Laravel job queue use kore. ekhane ekta simple example dewa holo jevabe queue use kora jay.
// job queue use kore example code likha holo nicher moto:

// folder: app/Jobs/GenerateQrPdfJob.php
// <?php
// namespace App\Jobs;
// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Foundation\Bus\Dispatchable;
// use Illuminate\Queue\InteractsWithQueue;
// use Illuminate\Queue\SerializesModels;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;
// use Barryvdh\DomPDF\Facade\Pdf;
// use Illuminate\Support\Facades\Storage;
// class GenerateQrPdfJob implements ShouldQueue
// {
//     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
//     protected $userId;
//     public function __construct($userId)
//     {
//         $this->userId = $userId;
//     }
//     public function handle()
//     {
//         $qrData = "https://yourwebsite.com/user/" . $this->userId;
//         $svg = QrCode::format('svg')
//             ->size(200)
//             ->errorCorrection('H')
//             ->generate($qrData);
//         $qrCode = base64_encode($svg);
//         $pdf = Pdf::loadView('qrpdf', compact('qrCode', 'qrData'));
//         $filePath = 'qr_pdfs/qr_code_' . $this->userId . '.pdf';
//         Storage::put($filePath, $pdf->output());
//     }
// }
//



