@php
    $menuLandingPage = [
        ['title' => 'Beranda', 'route' => 'landing-page.index'],
        ['title' => 'Tentang Kami', 'route' => 'landing-page.about'],
        ['title' => 'Kebijakan', 'route' => 'landing-page.policy'],
    ];
@endphp

<header class="my-container flex justify-between items-center">
    <x-logo />

    <nav class="hidden lg:block!">
        <ul
            class="flex gap-x-12 absolute inset-0 lg:static bg-background flex-col lg:flex-row justify-start lg:justify-center items-start lg:items-center p-5 lg:p-0 pr-16">
            @foreach ($menuLandingPage as $item)
                <li class="lg:mb-0! mb-5!">
                    <a href="{{ route($item['route']) }}"
                        class="
                        block transition-colors hover:text-primary! {{ !request()->routeIs($item['route']) ? 'text-text!' : 'text-primary' }}">
                        {{ $item['title'] }}
                    </a>
                </li>
            @endforeach

            <a href="{{ route('landing-page.login') }}" class="button lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                Login
            </a>
        </ul>
    </nav>


    <a id="menuToggle" href="#!" class="button p-2! [&_svg]:w-5 h-auto z-10 lg:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
        </svg>
    </a>

    <a href="{{ route('landing-page.login') }}" class="button hidden! lg:flex!">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <polyline points="10 17 15 12 10 7"></polyline>
            <line x1="15" y1="12" x2="3" y2="12"></line>
        </svg>
        Login
    </a>

</header>
