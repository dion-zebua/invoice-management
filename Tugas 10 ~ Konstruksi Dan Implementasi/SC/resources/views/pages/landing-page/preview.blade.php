<x-landing-page.layout :title="$title">
    <x-gradient>
        <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">{{ $title }}</h1>
    </x-gradient>


    <div class="space"></div>

    <div class="flex justify-center">

        <a href="{{ route('landing-page.invoice.download', $invoice) }}" class="button hidden! lg:flex!">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Download
        </a>
    </div>

    <div class="px-5 my-10">
        <div class="overflow-x-auto mx-auto max-w-175!">

            <div class="flex justify-center flex-col border border-text-muted **:text-sm! text-text w-full min-w-175! ">
                <div class="flex justify-between items-center bg-primary w-full p-3">
                    @for ($i = 0; $i < 3; $i++)
                        <span class="italic text-text-muted">
                            {{ $invoice->status }}
                        </span>
                    @endfor
                </div>

                <div class="flex justify-between items-center w-full p-3 my-2">
                    <img src="{{ asset('img/logo.webp') }}" alt="">
                    <ul class="text-right [&_li]:mb-1!">
                        <li class="font-semibold">#{{ $invoice->invoice_number }}</li>
                        <li>Order {{ $invoice->order_at }}</li>
                        <li>Exprie {{ $invoice->expire_at }}</li>
                    </ul>
                </div>

                <div
                    class="flex justify-between items-center w-full p-3 my-2 gap-y-40 [&_h2]:text-base! [&_h2]:mb-3.5! [&_hr]:border-text-muted [&_hr]:mb-3 [&_p]:mb-1! [&_p]:line-clamp-1! [&>div]:w-full [&>div]:max-w-60">
                    <div>
                        <h2>Invoice From</h2>
                        <hr>
                        <p>{{ $invoice->user->name ?? '-' }}</p>
                        <p>{{ $invoice->user->company ?? '-' }}</p>
                        <p>{{ $invoice->user->phone ?? '-' }}</p>
                    </div>
                    <div class="text-right">
                        <h2>Invoice To</h2>
                        <hr>
                        <p>{{ $invoice->client_name ?? '-' }}</p>
                        <p>{{ $invoice->client_company ?? '-' }}</p>
                        <p>{{ $invoice->client_phone ?? '-' }}</p>
                    </div>

                </div>



                <div class="px-3">
                    <x-dashboard.table>
                        <x-dashboard.thead>
                            <tr>
                                <th>Nama</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </x-dashboard.thead>
                        <x-dashboard.tbody>
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td class="max-w-17">{{ $item['name'] ?? '-' }}</td>
                                    <td>{{ $item['quantity'] ?? '-' }}</td>
                                    <td class="max-w-10">{{ $item['unit'] ?? '-' }}</td>
                                    <td>{{ formatRupiah($item['price'] ?? 0) }}</td>
                                    <td>{{ formatRupiah($item['amount'] ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </x-dashboard.tbody>
                    </x-dashboard.table>
                </div>

                <div class="px-3 [&_td]:border [&_td]:border-text-muted">
                    <x-dashboard.table>
                        <x-dashboard.tbody>
                            <tr>
                                <td class="w-1/2" rowspan="3" colspan="2">
                                    <p class="font-semibold">Terbilang</p>
                                    <p class="">{{ terbilang($invoice->grand_total ?? 0) }}</p>
                                </td>
                                <td>Subtotal</td>
                                <td>{{ formatRupiah($invoice->sub_total ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Diskon</td>
                                <td>{{ formatRupiah($invoice->discount ?? 0) }}</td>
                            </tr>

                            <tr>
                                <td>Total</td>
                                <td>
                                    {{ formatRupiah(($invoice->sub_total ?? 0) - ($invoice->discount ?? 0)) }}
                                </td>

                            </tr>
                            <tr>
                                <td rowspan="4" colspan="2">
                                    <p class="font-semibold">Metode Pembayaran</p>
                                    <p class="mb-2!">{{ $invoice->user->payment_account_holder ?? '-' }}</p>
                                    <p class="mb-2!">{{ $invoice->user->payment_account_number ?? '-' }}</p>
                                    <p class="mb-2!">{{ $invoice->user->payment_account_name ?? '-' }}</p>

                                </td>
                                <td>Pajak</td>
                                <td>
                                    {{ formatRupiah($invoice->tax == 1 ? (($invoice->sub_total ?? 0) - ($invoice->discount ?? 0)) * 0.11 : 0) }}
                                </td>
                            </tr>
                            <tr>
                                <td>Grand Total</td>
                                <td>{{ formatRupiah($invoice->grand_total ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Down Payment</td>
                                <td>{{ formatRupiah($invoice->down_payment ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Sisa</td>
                                <td>{{ formatRupiah($invoice->remaining_balance ?? 0) }}</td>
                            </tr>
                        </x-dashboard.tbody>
                    </x-dashboard.table>
                </div>
            </div>
        </div>
    </div>




</x-landing-page.layout>
