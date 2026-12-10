<x-dashboard.layout :title="$title">

    <x-dashboard.box>
        <h2>Edit Produk</h2>

        <form action="{{ route('dashboard.product.update', $product->id) }}" method="POST"
            class="grid! grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf
            @method('PUT')

            <div class="col-span-full">
                <label>Nama Produk</label>
                <input type="text" name="name"
                    value="{{ old('name', $product->name) }}" required>
            </div>

            <div>
                <label>Satuan</label>
                <input type="text" name="unit"
                    value="{{ old('unit', $product->unit) }}" required>
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="price"
                    value="{{ old('price', $product->price) }}"
                    min="0" step="0.01" required>
            </div>

            <div class="col-span-full">
                <button class="button mt-3" type="submit">
                    Update
                </button>
            </div>
        </form>
    </x-dashboard.box>

</x-dashboard.layout>
```