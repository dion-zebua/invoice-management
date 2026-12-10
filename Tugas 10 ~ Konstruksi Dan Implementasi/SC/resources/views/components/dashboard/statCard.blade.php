<x-dashboard.box>
    <div class="flex justify-between items-center">
        <h2 class="mb-0!">{{ "$total $title" }}</h2>
        <svg class="w-10 h-10 bg-primary text-text-muted rounded-button p-2 fill-none stroke-2 stroke-current"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path class="" d="{{ $icon }}" />
        </svg>
    </div>
    <a class="group mt-5 text-primary flex items-center" href="{{ $url }}">
        <span>Semua {{ $title }}</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-4 ml-2 group-hover:ml-4!">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
        </svg>
    </a>
</x-dashboard.box>
