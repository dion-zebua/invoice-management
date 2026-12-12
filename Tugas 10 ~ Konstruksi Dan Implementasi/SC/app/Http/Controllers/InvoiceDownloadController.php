<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class InvoiceDownloadController extends Controller
{
    public function generate(Invoice $invoice)
    {

        $invoice->load('items');


        $qrCode = $this->getQrCode(route('landing-page.invoice.preview', $invoice));

        $pdf = Pdf::loadView('invoice', [
            'data' => $invoice,
            'qrCode' => $qrCode,
            'logo' => base64_encode(
                file_get_contents(public_path('img/logo.webp'))
            )
        ])
            ->setWarnings(true)
            ->setOptions([
                'isRemoteEnabled' => true,
                'chroot' => public_path(),
            ])
            ->setHttpContext(stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ]));

        return $pdf->stream("invoice.pdf");
    }

    public function getQrCode(string  $url)
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->writerOptions([])
            ->validateResult(false)
            ->data($url)
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(200)
            ->margin(0)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
            ->build();

        header('Content-Type: ' . $result->getMimeType());
        $result->getDataUri();
        return $result->getDataUri();
    }
}
