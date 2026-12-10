<x-landing-page.layout :title="$title">
    <div class="my-container items-center mt-10 xl:mt-20 *:rounded-card">
        <x-gradient>
            <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">Onlinekan Invoice Anda Sekarang!</h1>
            <p class="max-w-150 text-center text-lg! text-text-muted!">Kelola, buat, dan kirim invoice secara online
                dengan
                mudah, cepat, dan
                praktis. Pantau transaksi bisnis Anda
                kapan saja, di mana saja.
            </p>

            <div class="flex items-center gap-5">
                <a href="{{ route('auth.login') }}" class="button second hover:bg-white/90! hover:text-title!">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    Login
                </a>
                <a target="_blank" href="{{ whatsappLink() }}"
                    class="button border-title-muted bg-transparent! hover:bg-primary-hover!">
                    <svg xmlns="http://www.w3.org/2000/svg"viewBox="0 0 24 24">
                        <path
                            d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                    Daftar
                </a>
            </div>
        </x-gradient>

    </div>

</x-landing-page.layout>
