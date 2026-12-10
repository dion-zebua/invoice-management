<x-dashboard.layout :title="$title">

    <x-dashboard.box>
        <h2>Tambah Invoice</h2>

        @php
            $items = old('items', [['name' => '', 'quantity' => 1, 'unit' => '', 'price' => 0]]);
        @endphp

        <form action="{{ route('dashboard.invoice.store') }}" method="POST"
            class="grid! grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-5" id="invoice-form">
            @csrf
            @method('POST')

            {{-- INFORMASI INVOICE --}}

            <div class="lg:col-span-2">
                <label>Order</label>
                <input type="date" name="order_at" value="{{ old('order_at', now()->format('Y-m-d')) }}" required>
            </div>

            <div class="lg:col-span-2">
                <label>Expire</label>
                <input type="date" name="expire_at" value="{{ old('expire_at') }}" required>
            </div>

            <div class="lg:col-span-2">
                <label>Status</label>
                <select name="status" required>
                    <option value="unpaid" @selected(old('status', 'unpaid') === 'unpaid')>
                        Belum Lunas
                    </option>
                    <option value="paid" @selected(old('status') === 'paid')>
                        Lunas
                    </option>
                </select>
            </div>

            {{-- INFORMASI CLIENT --}}

            <div class="lg:col-span-2">
                <label>Nama Perusahaan</label>
                <input type="text" name="client_company" value="{{ old('client_company') }}">
            </div>

            <div class="lg:col-span-2">
                <label>Nama Penerima</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" required>
            </div>

            <div class="lg:col-span-2">
                <label>Nomor Telepon</label>
                <input type="text" name="client_phone" value="{{ old('client_phone') }}">
            </div>

            <div class="sm:col-span-full lg:col-span-6">
                <label>Alamat</label>
                <textarea name="client_address" rows="2">{{ old('client_address') }}</textarea>
            </div>

            {{-- DAFTAR ITEM --}}

            <div class="col-span-full! mt-5">
                <h3>Produk / Jasa</h3>

                <div class="overflow-x-auto mt-3">
                    <table class="w-full min-w-212.5">
                        <thead>
                            <tr class="bg-text-muted text-left">
                                <th class="p-3">Produk / Jasa</th>
                                <th class="p-3 w-40">Qty</th>
                                <th class="p-3">Satuan</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3">Jumlah</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="invoice-items">
                            @foreach ($items as $i => $item)
                                <tr class="invoice-item border-b border-text-muted">
                                    <td class="p-2">
                                        <input type="text" name="items[{{ $i }}][name]"
                                            value="{{ $item['name'] ?? '' }}" required>
                                    </td>

                                    <td class="p-2">
                                        <input type="number" name="items[{{ $i }}][quantity]"
                                            class="item-quantity" value="{{ $item['quantity'] ?? 1 }}" min="1"
                                            required>
                                    </td>

                                    <td class="p-2">
                                        <input type="text" name="items[{{ $i }}][unit]"
                                            value="{{ $item['unit'] ?? '' }}" required>
                                    </td>

                                    <td class="p-2">
                                        <input type="number" name="items[{{ $i }}][price]"
                                            class="item-price" value="{{ $item['price'] ?? 0 }}" min="0"
                                            required>
                                    </td>

                                    <td class="p-2">
                                        <input type="number" class="item-amount"
                                            value="{{ ($item['quantity'] ?? 1) * ($item['price'] ?? 0) }}" readonly>
                                    </td>

                                    <td class="p-2 text-center">
                                        <button type="button" class="button remove-item second"
                                            aria-label="Hapus item">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>

                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="button" id="add-item" class="button second mt-5">
                    + Tambah
                </button>
            </div>

            {{-- RINGKASAN PEMBAYARAN --}}

            <div class="col-span-full! flex justify-end mt-5">
                <div class="w-full lg:w-1/2 grid grid-cols-3 gap-3 items-center">

                    <label class="text-right">Sub Total : Rp</label>
                    <input type="number" id="sub-total" value="0" disabled class="col-span-2">

                    <label class="text-right">Diskon : Rp</label>
                    <input type="number" name="discount" id="discount" value="{{ old('discount', 0) }}"
                        min="0" class="col-span-2">

                    <label class="text-right">Total : Rp</label>
                    <input type="number" id="total" value="0" disabled class="col-span-2">

                    <label class="text-right">Pajak 11% :</label>
                    <div class="col-span-2 flex items-center gap-2">
                        <input type="checkbox" name="tax" id="tax" value="1" class="w-4! h-4!"
                            @checked(old('tax'))>
                        <span>Rp</span>
                        <input type="number" id="tax-amount" value="0" disabled class="flex-1">
                    </div>

                    <label class="text-right font-bold">Grand Total : Rp</label>
                    <input type="number" id="grand-total" value="0" disabled class="col-span-2 font-bold">

                    <label class="text-right">DP : Rp</label>
                    <input type="number" name="down_payment" id="down-payment"
                        value="{{ old('down_payment', 0) }}" min="0" class="col-span-2">

                    <label class="text-right font-bold">Sisa : Rp</label>
                    <input type="number" id="remaining-balance" value="0" disabled
                        class="col-span-2 font-bold">

                </div>
            </div>

            {{-- SUBMIT --}}

            <div class="col-span-full! flex justify-end mt-3">
                <button class="button" type="submit">
                    Submit
                </button>
            </div>

        </form>
    </x-dashboard.box>

    <script>
        let itemIndex = {{ count($items) }};

        const container = document.getElementById('invoice-items');

        function calculateInvoice() {
            let subtotal = 0;

            document.querySelectorAll('.invoice-item').forEach(row => {
                const quantity = Number(row.querySelector('.item-quantity').value) || 0;
                const price = Number(row.querySelector('.item-price').value) || 0;

                const amount = quantity * price;

                row.querySelector('.item-amount').value = amount;

                subtotal += amount;
            });

            const discount = Number(document.getElementById('discount').value) || 0;
            const total = Math.max(0, subtotal - discount);

            const taxEnabled = document.getElementById('tax').checked;
            const taxAmount = taxEnabled ? Math.round(total * 0.11) : 0;

            const grandTotal = total + taxAmount;

            const downPayment = Number(document.getElementById('down-payment').value) || 0;
            const remaining = grandTotal - downPayment;

            document.getElementById('sub-total').value = subtotal;
            document.getElementById('total').value = total;
            document.getElementById('tax-amount').value = taxAmount;
            document.getElementById('grand-total').value = grandTotal;
            document.getElementById('remaining-balance').value = remaining;
        }

        document.getElementById('add-item').addEventListener('click', () => {
            const row = document.createElement('tr');

            row.className = 'invoice-item border-b';

            row.innerHTML = `
                <td class="p-2">
                    <input type="text" name="items[${itemIndex}][name]" required>
                </td>

                <td class="p-2">
                    <input type="number" name="items[${itemIndex}][quantity]"
                        class="item-quantity" value="1" min="1" required>
                </td>

                <td class="p-2">
                    <input type="text" name="items[${itemIndex}][unit]" required>
                </td>

                <td class="p-2">
                    <input type="number" name="items[${itemIndex}][price]"
                        class="item-price" value="0" min="0" required>
                </td>

                <td class="p-2">
                    <input type="number" class="item-amount" value="0" readonly>
                </td>

                <td class="p-2 text-center">
                    <button type="button" class="button remove-item second"
                        aria-label="Hapus item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </button>
                </td>
            `;

            container.appendChild(row);
            itemIndex++;

            calculateInvoice();
        });

        container.addEventListener('input', calculateInvoice);

        container.addEventListener('click', event => {
            const button = event.target.closest('.remove-item');

            if (!button) return;

            button.closest('.invoice-item').remove();
            calculateInvoice();
        });

        document.getElementById('discount').addEventListener('input', calculateInvoice);
        document.getElementById('down-payment').addEventListener('input', calculateInvoice);
        document.getElementById('tax').addEventListener('change', calculateInvoice);

        calculateInvoice();
    </script>

</x-dashboard.layout>
