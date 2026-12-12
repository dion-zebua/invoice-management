<x-dashboard.layout :title="$title">
    <x-dashboard.box>
        <h2>{{ $title }}</h2>
        <x-dashboard.table>
            <x-dashboard.thead>
                <tr>
                    <th>Kode</th>
                    <th>Penjual</th>
                    <th>Pembeli</th>
                    <th>Status</th>
                    <th>Harga</th>
                    <th></th>
                </tr>
            </x-dashboard.thead>
            <x-dashboard.tbody>
                @foreach ($invoice as $item)
                    <tr>
                        <td>
                            <a href="{{ $item['invoice_number'] ? route('landing-page.invoice.preview', $item) : '#!' }}"
                                class="{{ $item['invoice_number'] ? 'text-primary underline' : '' }}">
                                {{ $item['invoice_number'] ?? '-' }}
                            </a>
                        </td>
                        <td>{{ $item->user->company ?? '-' }}</td>
                        <td>{{ $item['client_company'] ?? '-' }}</td>
                        <td class="flex items-center gap-2">
                            @if ($item['status'] == 'paid')
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4 text-green-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4 text-red-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            @endif
                            {{ $item['status'] }}
                        </td>
                        <td>{{ formatRupiah($item['grand_total'] ?? 0) }}</td>
                        <td class="flex items-center gap-3 *:p-1 *:h-6 *:w-6 *:rounded-sm *:text-title-muted">
                            <a class="bg-yellow-600" href="{{ route('dashboard.invoice.edit', $item) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>
                            <form class="bg-red-600" action="{{ route('dashboard.invoice.destroy', $item) }}"
                                method="post">
                                @method('DELETE')
                                @csrf
                                <button type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>

                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-dashboard.tbody>
        </x-dashboard.table>
        {{ $invoice->links('components.dashboard.pagination') }}

    </x-dashboard.box>
</x-dashboard.layout>
