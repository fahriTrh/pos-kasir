<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Transaksi</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('transactions.index') }}" class="flex gap-2">
                    <input type="date" name="date" value="{{ $date }}" class="rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Tampilkan</button>
                </form>
                <div class="rounded bg-white px-4 py-2 shadow text-lg font-bold">Omzet: Rp {{ number_format($omzet, 0, ',', '.') }}</div>
            </div>

            <div class="overflow-x-auto rounded bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Waktu</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Kasir</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Item</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Total</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Bayar</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Kembalian</th>
                            <th class="px-4 py-3 text-center text-xs font-medium uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($transactions as $t)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $t->created_at->format('H:i:s') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $t->user->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-right text-sm">{{ $t->items_count }}</td>
                                <td class="px-4 py-3 text-right text-sm font-semibold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <a href="{{ route('transactions.receipt', $t) }}" class="text-indigo-600 hover:underline" target="_blank">Cetak Ulang</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Tidak ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>
