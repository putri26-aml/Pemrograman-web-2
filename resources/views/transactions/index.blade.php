<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi Mabook</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #fff0f6, #fdf2f8);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-pink {
            background: white;
            border: 1px solid #fbcfe8;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(236, 72, 153, 0.10);
        }

        .input-pink {
            width: 100%;
            padding: 12px;
            border: 2px solid #fbcfe8;
            border-radius: 12px;
            outline: none;
            background: #fffafd;
            transition: 0.3s;
        }

        .input-pink:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.12);
        }

        .btn-pink {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-pink:hover {
            background: #be185d;
        }

        .barang-card {
            background: #fff7fb;
            border: 1px solid #fbcfe8;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .btn-hapus-barang {
            background: #ffe4e6;
            color: #be123c;
            padding: 8px 15px;
            border-radius: 10px;
        }

        .history-row {
            transition: background 0.2s;
        }

        .history-row:hover {
            background: #fff1f8;
        }

        .number-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fce7f3;
            color: #db2777;
            font-weight: bold;
        }

        .qty-badge {
            display: inline-block;
            background: #fce7f3;
            color: #be185d;
            padding: 8px 16px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
        }

        .search-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #fbcfe8;
            border-radius: 14px;
            background: #fffafd;
            outline: none;
        }

        .search-input:focus {
            border-color: #ec4899;
        }

        button, a {
            transition: 0.2s;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">

        <div class="max-w-7xl mx-auto px-4 md:px-8 py-4 flex flex-wrap justify-between items-center gap-4">

            <div class="flex flex-wrap items-center gap-6 md:gap-10">

                <div>
                    <h1 class="text-2xl font-bold text-pink-500">
                        📚 Mabook
                    </h1>

                    <p class="text-xs text-gray-500">
                        Sistem Manajemen Buku
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                   class="text-gray-500 hover:text-pink-500">
                    Item
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="text-pink-500 font-semibold border-b-2 border-pink-500 pb-1">
                    Transaksi
                </a>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="text-pink-500 font-semibold hover:text-pink-700">
                    Logout
                </button>
            </form>

        </div>

    </nav>

    <main class="max-w-7xl mx-auto p-4 md:p-8">

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))

            <div class="bg-pink-100 border border-pink-300 text-pink-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>

        @endif

        <!-- NOTIFIKASI ERROR -->
        @if($errors->any())

            <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-6">

                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        <!-- FORM INPUT TRANSAKSI -->
        <div class="max-w-3xl mx-auto card-pink p-6 md:p-8">

            <div class="text-center mb-8">

                <div class="text-4xl mb-3">
                    🛒
                </div>

                <h2 class="text-3xl font-bold text-pink-500">
                    Input Transaksi
                </h2>

                <p class="text-pink-400 mt-2">
                    Tambahkan beberapa buku dalam satu transaksi
                </p>

            </div>

            <form
                action="{{ route('transactions.store') }}"
                method="POST"
                id="formTransaksi">

                @csrf

                <!-- DAFTAR BARANG -->
                <div id="daftarBarang">

                    <div class="barang-card">

                        <div class="flex justify-between items-center mb-4">

                            <h3 class="font-bold text-pink-600">
                                📖 Barang 1
                            </h3>

                        </div>

                        <!-- PILIH BUKU -->
                        <div class="mb-4">

                            <label class="block mb-2 font-semibold">
                                Pilih Buku
                            </label>

                            <select
                                name="items[0][product_id]"
                                class="input-pink pilihan-buku"
                                required>

                                <option value="">
                                    -- Pilih Buku --
                                </option>

                                @foreach($products as $product)

                                    <option
                                        value="{{ $product->id }}"
                                        data-stock="{{ $product->stock }}">

                                        {{ $product->nama_barang }}
                                        (Stok: {{ $product->stock }})

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- JUMLAH -->
                        <div>

                            <label class="block mb-2 font-semibold">
                                Jumlah
                            </label>

                            <input
                                type="number"
                                name="items[0][qty]"
                                value="1"
                                min="1"
                                class="input-pink jumlah-barang"
                                required>

                        </div>

                    </div>

                </div>

                <!-- TAMBAH BARANG -->
                <button
                    type="button"
                    id="tambahBarang"
                    class="w-full bg-pink-100 hover:bg-pink-200 text-pink-600 font-bold py-3 rounded-xl mb-5 border-2 border-dashed border-pink-300">

                    + Tambah Barang

                </button>

                <!-- TOTAL JENIS BARANG -->
                <div class="bg-pink-50 rounded-xl p-4 mb-5 flex justify-between">

                    <span class="font-semibold text-pink-700">
                        Jenis Barang:
                    </span>

                    <span id="totalBarang" class="font-bold text-pink-600">
                        1
                    </span>

                </div>

                <!-- SIMPAN -->
                <button
                    type="submit"
                    class="btn-pink w-full">

                    💕 Simpan Transaksi

                </button>

            </form>

        </div>

        <!-- RIWAYAT TRANSAKSI -->
        @php
            $tab = request('tab') === 'completed'
                ? 'completed'
                : 'active';

            $riwayat = $transactions->filter(function ($transaction) use ($tab) {
                return (bool) $transaction->is_completed === ($tab === 'completed');
            });
        @endphp

        <div class="card-pink mt-10 overflow-hidden">

            <!-- HEADER RIWAYAT -->
            <div class="bg-gradient-to-r from-pink-100 to-rose-100 p-6">

                <div class="flex flex-wrap justify-between items-center gap-4">

                    <div>

                        <h3 class="text-xl font-bold text-pink-600">
                            📋 Riwayat Transaksi
                        </h3>

                        <p class="text-sm text-pink-500 mt-1">
                            Kelola transaksi aktif dan arsip Mabook
                        </p>

                    </div>

                    <div class="bg-white px-5 py-3 rounded-full text-pink-600 font-semibold text-sm">

                        🌸 {{ $riwayat->count() }} Data

                    </div>

                </div>

            </div>

            <!-- MENU AKTIF DAN ARSIP -->
            <div class="flex flex-wrap gap-3 p-5 border-b border-pink-100">

                <a href="{{ route('transactions.index') }}"
                   class="px-5 py-3 rounded-xl font-semibold
                   {{ $tab === 'active'
                       ? 'bg-pink-500 text-white'
                       : 'bg-pink-100 text-pink-600 hover:bg-pink-200' }}">

                    📋 Transaksi Aktif

                </a>

                <a href="{{ route('transactions.index', ['tab' => 'completed']) }}"
                   class="px-5 py-3 rounded-xl font-semibold
                   {{ $tab === 'completed'
                       ? 'bg-pink-500 text-white'
                       : 'bg-pink-100 text-pink-600 hover:bg-pink-200' }}">

                    📦 Arsip Selesai

                </a>

            </div>

            <!-- PENCARIAN -->
            <div class="p-5 border-b border-pink-100">

                <label for="cariTransaksi"
                       class="block font-semibold text-pink-700 mb-3">

                    🔍 Cari Riwayat Transaksi

                </label>

                <input
                    type="text"
                    id="cariTransaksi"
                    placeholder="Ketik nama buku yang ingin dicari..."
                    class="search-input">

            </div>

            <!-- TABEL RIWAYAT -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-pink-50 text-pink-700">

                        <tr>
                            <th class="px-5 py-4 text-center">No</th>
                            <th class="px-5 py-4">Nama Buku</th>
                            <th class="px-5 py-4 text-center">Jumlah</th>
                            <th class="px-5 py-4 text-center">Tanggal</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($riwayat as $transaction)

                            <tr class="history-row border-b border-pink-100">

                                <!-- NOMOR -->
                                <td class="px-5 py-5 text-center">

                                    <span class="number-badge">
                                        {{ $loop->iteration }}
                                    </span>

                                </td>

                                <!-- NAMA BUKU -->
                                <td class="px-5 py-5">

                                    <div class="flex items-center gap-3">

                                        <span class="text-xl">📚</span>

                                        <div>

                                            <p class="nama-buku font-semibold text-gray-800">

                                                {{ $transaction->product?->nama_barang ?? 'Produk telah dihapus' }}

                                            </p>

                                            <p class="text-xs text-pink-400 mt-1">
                                                Koleksi Mabook
                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <!-- JUMLAH -->
                                <td class="px-5 py-5 text-center">

                                    <span class="qty-badge">
                                        {{ $transaction->qty }} Buku
                                    </span>

                                </td>

                                <!-- TANGGAL -->
                                <td class="px-5 py-5 text-center">

                                    <div class="font-semibold text-gray-700 whitespace-nowrap">
                                        {{ $transaction->created_at->format('d-m-Y') }}
                                    </div>

                                    <div class="text-xs text-pink-400 mt-1">
                                        {{ $transaction->created_at->format('H:i') }}
                                    </div>

                                </td>

                                <!-- STATUS -->
                                <td class="px-5 py-5 text-center">

                                    @if($transaction->is_completed)

                                        <span class="inline-block bg-green-100 text-green-700 px-3 py-2 rounded-full text-sm font-semibold">
                                            ✅ Selesai
                                        </span>

                                    @else

                                        <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-2 rounded-full text-sm font-semibold">
                                            Aktif
                                        </span>

                                    @endif

                                </td>

                                <!-- TOMBOL AKSI -->
                                <td class="px-5 py-5">

                                    <div class="flex flex-wrap justify-center gap-2">

                                        @if(!$transaction->is_completed)

                                            <!-- SELESAI -->
                                            <form
                                                action="{{ route('transactions.complete', $transaction->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold">

                                                    ✅ Selesai

                                                </button>

                                            </form>

                                        @else

                                            <!-- AKTIFKAN LAGI -->
<form
    action="{{ route('transactions.restore', $transaction->id) }}"
    method="POST">

    @csrf
    @method('PATCH')

    <button
        type="submit"
        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold">

        ↩️ Aktifkan

    </button>

</form>

<!-- DOWNLOAD PDF TRANSAKSI SELESAI -->
<a
    href="{{ route('transactions.pdf', $transaction->id) }}"
    class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-xl text-sm font-semibold inline-block">

    📄 Download PDF

</a>

@endif

<!-- HAPUS TRANSAKSI -->
                                        <form
                                            action="{{ route('transactions.destroy', $transaction->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus catatan transaksi ini secara permanen? Stok tidak akan dikembalikan.')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-semibold">

                                                🗑️ Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="py-12 text-center text-gray-400">

                                    🌸 Belum ada transaksi pada bagian ini.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PESAN PENCARIAN -->
            <div id="pesanTidakDitemukan"
                 class="hidden text-center py-8 text-pink-500">

                🔍 Nama buku tidak ditemukan.

            </div>

            <!-- FOOTER -->
            <div class="bg-pink-50 px-6 py-5 flex flex-wrap justify-between gap-3">

                <p class="text-sm text-pink-500">
                    🌷 Mabook | Manajemen Riwayat Transaksi
                </p>

                <p class="text-sm font-semibold text-pink-600">
                    Ditampilkan:
                    <span id="jumlahDitampilkan">
                        {{ $riwayat->count() }}
                    </span>
                    data
                </p>

            </div>

        </div>

    </main>

    <!-- JAVASCRIPT -->
    <script>

        // ==========================================
        // TAMBAH BANYAK BARANG
        // ==========================================

        const daftarBarang = document.getElementById('daftarBarang');
        const tombolTambah = document.getElementById('tambahBarang');
        const totalBarang = document.getElementById('totalBarang');
        const formTransaksi = document.getElementById('formTransaksi');

        let nomorBarang = 1;

        function perbaruiNomorBarang() {

            const semuaBarang = daftarBarang.querySelectorAll('.barang-card');

            semuaBarang.forEach((barang, index) => {

                barang.querySelector('h3').textContent =
                    '📖 Barang ' + (index + 1);

            });

            totalBarang.textContent = semuaBarang.length;

        }

        tombolTambah.addEventListener('click', function() {

            const semuaBarang = daftarBarang.querySelectorAll('.barang-card');

            if (semuaBarang.length >= 50) {
                alert('Maksimal 50 jenis barang dalam satu transaksi.');
                return;
            }

            const barangPertama = semuaBarang[0];

            const barangBaru = barangPertama.cloneNode(true);

            barangBaru.querySelectorAll('select').forEach(select => {

                select.name = `items[${nomorBarang}][product_id]`;
                select.value = '';

            });

            barangBaru.querySelectorAll('input').forEach(input => {

                input.name = `items[${nomorBarang}][qty]`;
                input.value = 1;

            });

            const header = barangBaru.querySelector('.flex');

            // Pastikan hasil clone tidak membawa tombol hapus lama
            header.querySelectorAll('.btn-hapus-barang').forEach(button => {
                button.remove();
            });

            const tombolHapus = document.createElement('button');

            tombolHapus.type = 'button';
            tombolHapus.className = 'btn-hapus-barang';
            tombolHapus.textContent = 'Hapus Barang';

            tombolHapus.addEventListener('click', function() {

                barangBaru.remove();
                perbaruiNomorBarang();

            });

            header.appendChild(tombolHapus);

            daftarBarang.appendChild(barangBaru);

            nomorBarang++;

            perbaruiNomorBarang();

        });

        // ==========================================
        // VALIDASI TRANSAKSI
        // ==========================================

        formTransaksi.addEventListener('submit', function(event) {

            const semuaBarang = daftarBarang.querySelectorAll('.barang-card');

            const bukuDipilih = new Set();

            if (semuaBarang.length > 50) {

                alert('Maksimal 50 jenis barang dalam satu transaksi.');
                event.preventDefault();
                return;

            }

            for (const barang of semuaBarang) {

                const pilihan = barang.querySelector('select');
                const jumlahInput = barang.querySelector('input');

                const produkId = pilihan.value;
                const jumlah = Number(jumlahInput.value);

                if (!produkId) {

                    alert('Silakan pilih semua buku terlebih dahulu!');
                    event.preventDefault();
                    return;

                }

                const opsi = pilihan.selectedOptions[0];
                const stok = Number(opsi.dataset.stock);

                if (!Number.isInteger(jumlah) || jumlah < 1) {

                    alert('Jumlah barang minimal 1!');
                    event.preventDefault();
                    return;

                }

                if (bukuDipilih.has(produkId)) {

                    alert('Buku yang sama tidak boleh dipilih dua kali!');
                    event.preventDefault();
                    return;

                }

                bukuDipilih.add(produkId);

                if (jumlah > stok) {

                    alert('Jumlah melebihi stok tersedia!');
                    event.preventDefault();
                    return;

                }

            }

            if (!confirm('Yakin ingin menyimpan transaksi ini?')) {
                event.preventDefault();
            }

        });

        // ==========================================
        // PENCARIAN RIWAYAT TRANSAKSI
        // ==========================================

        const inputCari = document.getElementById('cariTransaksi');

        const barisTransaksi = document.querySelectorAll('.history-row');

        const pesanTidakDitemukan =
            document.getElementById('pesanTidakDitemukan');

        const jumlahDitampilkan =
            document.getElementById('jumlahDitampilkan');

        inputCari.addEventListener('input', function() {

            const keyword = this.value.toLowerCase().trim();

            let ditemukan = 0;

            barisTransaksi.forEach(function(row) {

                const namaBuku = row.querySelector('.nama-buku')
                    .textContent.toLowerCase();

                if (namaBuku.includes(keyword)) {

                    row.style.display = '';
                    ditemukan++;

                } else {

                    row.style.display = 'none';

                }

            });

            jumlahDitampilkan.textContent = ditemukan;

            if (ditemukan === 0 && barisTransaksi.length > 0) {

                pesanTidakDitemukan.classList.remove('hidden');

            } else {

                pesanTidakDitemukan.classList.add('hidden');

            }

        });

    </script>

</body>
</html>