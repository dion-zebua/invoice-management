<x-landing-page.layout :title="$title">
    <x-gradient>
        <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">{{ $title }}</h1>
    </x-gradient>


    <div class="space"></div>

    <div class="my-container grid grid-cols-1 lg:grid-cols-2 items-center!">
        <img src="{{ asset('img/card.webp') }}" class="h-100 lg:h-150 object-cover w-full rounded-button shadow"
            alt="{{ $title }}">
        <div class="">
            <div class="p-5 lg:p-10 shadow text-justify lg:max-h-125! overflow-y-auto rounded-card -mt-5 lg:mt-0 lg:-ml-20 bg-background">
                <h2 class="mt-5 lg:mt-0">Buat & Cetak Invoice dengan Mudah</h2>
                <p>{{ env('APP_URL') }} adalah solusi praktis untuk membuat dan mencetak invoice dengan cepat. Dirancang
                    untuk bisnis dari
                    skala kecil hingga besar, platform ini memudahkan pengguna dalam menghasilkan faktur profesional
                    tanpa kesulitan. Dengan fitur otomatisasi, Anda dapat menginput detail pelanggan, menyesuaikan
                    produk, dan mencetak atau mengunduh invoice hanya dalam beberapa klik.
                </p>
                <p>

                    Selain kemudahan penggunaan, juga menawarkan fleksibilitas dalam menyesuaikan desain faktur sesuai
                    kebutuhan bisnis Anda. Dengan sistem yang responsif dan user-friendly, Anda dapat mengelola
                    transaksi lebih efisien, menghemat waktu, dan meningkatkan profesionalisme dalam setiap pembayaran
                    yang Anda proses.
                </p>
            </div>
        </div>
    </div>


</x-landing-page.layout>
