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
        $phone = '6288289317870';
        $message = 'Halo Dion Zebua, saya ingin bertanya mengenai invoice Anda.';

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
