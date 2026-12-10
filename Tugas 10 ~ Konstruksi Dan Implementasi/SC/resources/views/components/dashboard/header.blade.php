<header class="flex justify-between items-center p-5 z-10! border-b border-text-muted">


    <div class="flex justify-between items-center gap-4">

        <a id="menuToggle" href="#!" class="button second text-primary p-2!">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
            </svg>
        </a>

        <x-logo />
    </div>


    <div class="flex justify-between items-center gap-1 relative group" tabindex="0" role="button">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-7 stroke-primary">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        <span class="text-sm">
            {{ Str::limit(auth()->user()->name, 10, '...') }}
        </span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-4 stroke-text">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>

        <div class=" absolute group-hover:block! group-focus:block! group-active::block! hidden top-0 right-3 pt-10">
            <ul
                class="[&_li]:hover:text-primary! bg-background border border-text-muted shadow rounded-card py-5 [&_li]:px-10">
                <li><a href="{{ route('dashboard.profile') }}">Profil</a></li>
                <hr class="mb-3 border-text-muted">
                <li class="mb-0!">
                    <form action="{{ route('auth.logout.destroy') }}" method="post">
                        @method('POST')
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>


</header>
