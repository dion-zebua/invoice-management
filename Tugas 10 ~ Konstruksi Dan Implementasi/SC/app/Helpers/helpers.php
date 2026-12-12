<?php

if (! function_exists('formatRupiah')) {
    function formatRupiah(int|float $number): string
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}


if (! function_exists('whatsappLink')) {
    function whatsappLink(): string
    {
        $phone = '6288214535126';
        $message = 'Halo Dion Zebua, saya ingin bertanya mengenai invoice Anda.';

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}



if (! function_exists('terbilang')) {
    function terbilang(int $angka)
    {
        $angka = abs((int) $angka);

        $huruf = [
            '',
            'satu',
            'dua',
            'tiga',
            'empat',
            'lima',
            'enam',
            'tujuh',
            'delapan',
            'sembilan',
            'sepuluh',
            'sebelas',
        ];

        if ($angka < 12) {
            return $huruf[$angka];
        }

        if ($angka < 20) {
            return terbilang($angka - 10) . ' belas';
        }

        if ($angka < 100) {
            return terbilang(intdiv($angka, 10)) . ' puluh ' . terbilang($angka % 10);
        }

        if ($angka < 200) {
            return 'seratus ' . terbilang($angka - 100);
        }

        if ($angka < 1000) {
            return terbilang(intdiv($angka, 100)) . ' ratus ' . terbilang($angka % 100);
        }

        if ($angka < 2000) {
            return 'seribu ' . terbilang($angka - 1000);
        }

        if ($angka < 1000000) {
            return terbilang(intdiv($angka, 1000)) . ' ribu ' . terbilang($angka % 1000);
        }

        if ($angka < 1000000000) {
            return terbilang(intdiv($angka, 1000000)) . ' juta ' . terbilang($angka % 1000000);
        }

        if ($angka < 1000000000000) {
            return terbilang(intdiv($angka, 1000000000)) . ' miliar ' . terbilang($angka % 1000000000);
        }

        return 'angka terlalu besar';
    }
}
