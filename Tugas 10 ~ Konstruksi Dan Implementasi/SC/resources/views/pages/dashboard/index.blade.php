<x-dashboard.layout :title="$title">
    <div
        class="grid grid-cols-1 sm:grid-cols-2 
        {{ auth()->user()->role == 'admin' ? 'lg:grid-cols-3 sm:[&>*:first-child]:col-span-full lg:[&>*:first-child]:col-span-1' : '' }}
        sm:gap-x-5 lg:gap-x-10 gap-y-10 ">
        @if (auth()->user()->role == 'admin')
            <x-dashboard.statCard :total="$count['user']" title='Pengguna'
                icon='M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'
                :url="route('dashboard.user.index')" />
        @endif

        <x-dashboard.statCard :total="$count['product']" title='Product'
            icon='m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'
            :url="route('dashboard.product.index')" />

        <x-dashboard.statCard :total="$count['invoice']" title='Invoice'
            icon='M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'
            :url="route('dashboard.invoice.index')" />
    </div>

    @if (auth()->user()->role == 'admin')

    <x-dashboard.box>
        <h2>Pengguna Terbaru</h2>
        <x-dashboard.table>
            <x-dashboard.thead>
                <tr>
                    <th>Nama</th>
                    <th>Perusahaan</th>
                    <th>Telepon</th>
                    <th>Role</th>
                </tr>
            </x-dashboard.thead>
            <x-dashboard.tbody>
                @foreach ($user as $item)
                    <tr>
                        <td>{{ $item['name'] ?? '-' }}</td>
                        <td>{{ $item['company'] ?? '-' }}</td>
                        <td>{{ $item['phone'] ?? '-' }}</td>
                        <td>
                            <span
                                class="{{ $item['role'] == 'admin' ? 'bg-indigo-500' : 'bg-amber-500' }} rounded-button w-16 text-sm! text-center shadow px-1 py-0.5 block text-text-muted">{{ $item['role'] }}</span>
                        </td>
                    </tr>
                @endforeach
            </x-dashboard.tbody>
        </x-dashboard.table>
    </x-dashboard.box>
    @endif


    <x-dashboard.box>
        <h2>Invoice Terbaru</h2>
        <x-dashboard.table>
            <x-dashboard.thead>
                <tr>
                    <th>Kode</th>
                    <th>Penjual</th>
                    <th>Pembeli</th>
                    <th>Status</th>
                    <th>Biaya</th>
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
                    </tr>
                @endforeach
            </x-dashboard.tbody>
        </x-dashboard.table>
    </x-dashboard.box>



</x-dashboard.layout>
