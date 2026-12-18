<!DOCTYPE html>
<html>
<head>
    <title>Mabook</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-50">

    <nav class="bg-white shadow-md">

        <div class="container mx-auto px-8 py-4 flex justify-between items-center">

            <div class="flex items-center gap-10">

                <div>
                    <h1 class="text-2xl font-bold text-pink-500">
                        📚 Mabook
                    </h1>

                    <p class="text-xs text-gray-500">
                        Sistem Manajemen Buku
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                   class="text-pink-500 font-semibold border-b-2 border-pink-500 pb-1">
                    Item
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="text-gray-500 hover:text-pink-500">
                    Transaksi
                </a>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="text-pink-500 font-semibold hover:text-pink-700">

                    Logout

                </button>

            </form>

        </div>

    </nav>

    <div class="container mx-auto p-8">

        @if(session('success'))

        <div class="bg-pink-100 border border-pink-300 text-pink-700 p-4 rounded-xl mb-6">

            🌸 {{ session('success') }}

        </div>

        @endif

        <div class="flex gap-4 mb-6">

            <a href="{{ route('products.create') }}"
               class="bg-pink-400 hover:bg-pink-500 text-white px-6 py-3 rounded-full shadow">

                ➕ Tambah Buku

            </a>

            <a href="{{ route('products.pdf') }}"
               class="bg-rose-400 hover:bg-rose-500 text-white px-6 py-3 rounded-full shadow">

                📄 Simpan PDF

            </a>

        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <table class="w-full">

                <thead>

                    <tr class="bg-pink-100 text-pink-700">

                        <th class="p-4 text-left">
                            Nama Buku
                        </th>

                        <th class="p-4 text-center">
                            Harga
                        </th>

                        <th class="p-4 text-center">
                            Stok
                        </th>

                        <th class="p-4">
                            Deskripsi
                        </th>

                        <th class="p-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($products as $product)

                    <tr class="border-b hover:bg-pink-50">

                        <td class="p-4 font-medium text-gray-700">
                            {{ $product->nama_barang }}
                        </td>

                        <td class="p-4 text-center">
                            Rp {{ number_format($product->harga,0,',','.') }}
                        </td>

                        <td class="p-4 text-center">
                            {{ $product->stock }}
                        </td>

                        <td class="p-4 text-sm text-gray-600 max-w-md">
                            {{ \Illuminate\Support\Str::limit($product->deskripsi, 120) }}
                        </td>

                        <td class="p-4 text-center">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-lg">

                                    Edit

                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded-lg">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>