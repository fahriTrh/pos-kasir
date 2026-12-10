<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Produk</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('products.index') }}" class="flex gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / barcode..." class="rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Cari</button>
                </form>
                <a href="{{ route('products.create') }}" class="rounded bg-green-600 px-4 py-2 text-center text-white hover:bg-green-700">+ Tambah Produk</a>
            </div>

            <div class="overflow-x-auto rounded bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Barcode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Nama Produk</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Harga Beli</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Harga Jual</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Stok</th>
                            <th class="px-4 py-3 text-center text-xs font-medium uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($products as $p)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $p->kode_barcode ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $p->nama_produk }}</td>
                                <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm">{{ $p->stok }}</td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <a href="{{ route('products.edit', $p) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf @method('DELETE')
                                        <button class="ms-2 text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
