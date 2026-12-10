<x-dashboard.layout :title="$title">

    <x-dashboard.box>
        <h2>Edit Invoice</h2>

        <form action="{{ route('dashboard.invoice.update', $invoice->id) }}" method="POST"
            class="grid! grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf
            @method('PUT')

            <div class="col-span-full">
                <label>Status</label>
                <select name="status" required>
                    <option value="unpaid" @selected(old('status', $invoice->status) === 'unpaid')>
                        Belum Lunas
                    </option>
                    <option value="paid" @selected(old('status', $invoice->status) === 'paid')>
                        Lunas
                    </option>
                </select>
            </div>

            <div>
                <label>Tanggal Order</label>
                <input type="datetime-local" name="order_at"
                    value="{{ old('order_at', $invoice->order_at ? \Carbon\Carbon::parse($invoice->order_at)->format('Y-m-d\TH:i') : '') }}"
                    required>
            </div>

            <div>
                <label>Tanggal Kedaluwarsa</label>
                <input type="datetime-local" name="expire_at"
                    value="{{ old('expire_at', $invoice->expire_at ? \Carbon\Carbon::parse($invoice->expire_at)->format('Y-m-d\TH:i') : '') }}"
                    required>
            </div>

            <div class="col-span-full">
                <button class="button mt-3" type="submit">
                    Update
                </button>
            </div>
        </form>
    </x-dashboard.box>

</x-dashboard.layout>
