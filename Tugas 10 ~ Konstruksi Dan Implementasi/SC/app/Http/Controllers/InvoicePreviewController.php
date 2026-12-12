<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoicePreviewController extends Controller
{
    public function show(Invoice $invoice)
    {

        $invoice->load('items');

        return view('pages.landing-page.preview', [
            'title' => "Invoice #$invoice->invoice_number",
            'invoice' => $invoice,
        ]);
    }
}
