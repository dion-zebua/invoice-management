<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        return view('pages.dashboard.invoice.index', [
            'title' => 'Semua Invoice',
            'invoice' => Invoice::select('invoice_number', 'user_id', 'id', 'client_company', 'status', 'grand_total')
                ->with('user:id,company')
                ->when($user->role !== 'admin', fn($query) => $query->where('user_id', $user->id))

                ->orderByDesc('id')
                ->limit(5)
                ->paginate(50)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.dashboard.invoice.create', [
            'title' => 'Tambah Invoice',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(StoreInvoiceRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data, $request) {

            // Hitung subtotal
            $subTotal = collect($data['items'])->sum(
                fn($item) => $item['price'] * $item['quantity']
            );

            // Hitung diskon
            $discount = $data['discount'] ?? 0;

            if ($discount > $subTotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Diskon tidak boleh melebihi subtotal.',
                ]);
            }

            $total = $subTotal - $discount;

            // Hitung pajak 11%
            $tax = !empty($data['tax']) ? 1 : 0;

            $taxAmount = $tax ? round($total * 0.11) : 0;

            // Hitung grand total
            $grandTotal = $total + $taxAmount;

            // Hitung DP dan sisa pembayaran
            $downPayment = $data['down_payment'] ?? 0;

            if ($downPayment > $grandTotal) {
                throw ValidationException::withMessages([
                    'down_payment' => 'DP tidak boleh melebihi grand total.',
                ]);
            }

            $remainingBalance = $grandTotal - $downPayment;

            // Simpan invoice
            $invoice = Invoice::create([
                'user_id' => $request->user()->id,
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6)),

                'client_name' => $data['client_name'],
                'client_company' => $data['client_company'] ?? null,
                'client_phone' => $data['client_phone'] ?? null,
                'client_address' => $data['client_address'] ?? null,

                'sub_total' => $subTotal,
                'tax' => $tax,
                'discount' => $discount,
                'grand_total' => $grandTotal,

                'down_payment' => $downPayment,
                'remaining_balance' => $remainingBalance,

                'status' => $data['status'],
                'order_at' => $data['order_at'],
                'expire_at' => $data['expire_at'],
            ]);

            // Simpan seluruh item invoice
            foreach ($data['items'] as $item) {
                $invoice->items()->create([
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'amount' => $item['price'] * $item['quantity'],
                ]);
            }

            return redirect()
                ->route('dashboard.invoice.index')
                ->withErrors('Invoice berhasil ditambahkan.');
        });
    }


    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        return view('pages.dashboard.invoice.edit', [
            'title' => 'Edit Invoice',
            'invoice' => $invoice,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {

        $invoice->update($request->validated());

        return redirect()
            ->route('dashboard.invoice.index')
            ->withErrors('Invoice berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()
            ->route('dashboard.invoice.index')
            ->withErrors('Invoice berhasil dihapus.');
    }
}
