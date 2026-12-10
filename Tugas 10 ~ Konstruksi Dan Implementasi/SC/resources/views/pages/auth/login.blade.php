<x-landing-page.layout :title="$title">
    <x-gradient>
        <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">{{ $title }}</h1>
    </x-gradient>


    <div class="space"></div>

    <form action="{{ route('auth.login.store') }}" method="POST"
        class="my-container max-w-110 shadow rounded-card border-t-8 border-primary p-5 grid! grid-cols-1 gap-y-5">
        @method('POST') @csrf
        <h2 class="mb-0!">Login</h2>

        <hr class="border-text-muted ">

        <x-error />

        <div class="">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="">
            <label>Password</label>
            <input type="text" name="password" required>
        </div>

        <button class="button mt-3" type="submit">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                <polyline points="10 17 15 12 10 7"></polyline>
                <line x1="15" y1="12" x2="3" y2="12"></line>
            </svg>
            Login
        </button>

        <div class="flex items-center">
            <hr class="border-text-muted w-full">
            <span class="text-text/90 px-5 text-sm">Atau</span>
            <hr class="border-text-muted w-full">
        </div>

        <a target="_blank" href="{{ whatsappLink() }}" class="button second">
            <svg xmlns="http://www.w3.org/2000/svg"viewBox="0 0 24 24">
                <path
                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
            </svg>

            Daftar
        </a>
    </form>


</x-landing-page.layout>
