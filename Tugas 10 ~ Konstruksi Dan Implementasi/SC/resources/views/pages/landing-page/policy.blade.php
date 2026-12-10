<x-landing-page.layout :title="$title">
    <x-gradient>
        <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">{{ $title }}</h1>
    </x-gradient>


    <div class="space"></div>

    <div class="my-container grid grid-cols-1 lg:grid-cols-2 items-center!">
        <img src="{{ asset('img/card.webp') }}" class="h-100 lg:h-150 object-cover w-full rounded-button shadow"
            alt="{{ $title }}">
        <div class="">
            <div
                class="p-5 lg:p-10 shadow text-justify lg:max-h-125! overflow-y-auto rounded-card -mt-5 lg:mt-0 lg:-ml-20 bg-background">
                <h2 class="mt-5 lg:mt-0">Kebijakan Privasi</h2>
                <p>Selamat datang di ! Kami berkomitmen untuk melindungi privasi dan keamanan data pengguna kami.
                    Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda
                    saat menggunakan layanan kami.
                </p>
                <p>

                    Kami dapat mengumpulkan informasi berikut saat Anda menggunakan layanan kami:
                </p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>
                        Informasi Pribadi: Nama, alamat email, dan informasi kontak lainnya yang Anda berikan saat
                        mendaftar atau menghubungi kami.
                    </li>
                    <li>
                        Data Invoice: Informasi terkait faktur seperti nama pelanggan, rincian transaksi, dan jumlah
                        pembayaran.
                    </li>
                </ul>

                <p>Kami menggunakan informasi yang dikumpulkan untuk:

                    Memproses dan membuat invoice sesuai permintaan pengguna.
                    Mengelola akun dan memberikan dukungan pelanggan.
                    Meningkatkan pengalaman pengguna dan keamanan sistem.
                    Mengirimkan pembaruan atau penawaran yang relevan (opsional).</p>

                <p>Kami dapat memperbarui kebijakan ini sewaktu-waktu untuk mencerminkan perubahan layanan atau
                    peraturan hukum. Kami akan memberi tahu pengguna tentang pembaruan signifikan melalui email atau
                    pemberitahuan di situs web.</p>
            </div>
        </div>
    </div>


</x-landing-page.layout>
