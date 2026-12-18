<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk | Toko Buku</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #fff0f6, #ffe4ef);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .create-card {
            background: white;
            border: 1px solid #ffd1e3;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.12);
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #fbcfe8;
            border-radius: 12px;
            background: #fffafd;
            outline: none;
            transition: 0.3s;
        }

        .form-input:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.12);
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #9d174d;
        }

        .btn-save {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #db2777, #be185d);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(236, 72, 153, 0.25);
        }

        .btn-back {
            background: #fce7f3;
            color: #be185d;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #fbcfe8;
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="p-4 md:p-10">

    <div class="max-w-3xl mx-auto create-card p-6 md:p-10">

        <!-- HEADER -->
        <div class="text-center mb-8">

            <div class="text-5xl mb-3">
                🌸
            </div>

            <h1 class="text-3xl font-bold text-pink-600">
                Tambah Produk
            </h1>

            <p class="text-pink-400 mt-2">
                Tambahkan koleksi buku baru ke toko kamu
            </p>

        </div>

        <!-- FORM TAMBAH PRODUK -->
        <form
            action="{{ route('products.store') }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menyimpan data ini?')">

            @csrf

            <!-- NAMA BARANG -->
            <div class="mb-5">

                <label class="form-label">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    value="{{ old('nama_barang') }}"
                    class="form-input"
                    placeholder="Masukkan nama buku"
                    required>

            </div>

            <!-- HARGA -->
            <div class="mb-5">

                <label class="form-label">
                    Harga
                </label>

                <input
                    type="number"
                    name="harga"
                    min="0"
                    value="{{ old('harga') }}"
                    class="form-input"
                    placeholder="Masukkan harga buku"
                    required>

            </div>

            <!-- STOK -->
            <div class="mb-5">

                <label class="form-label">
                    Stok
                </label>

                <input
                    type="number"
                    name="stock"
                    min="0"
                    value="{{ old('stock') }}"
                    class="form-input"
                    placeholder="Masukkan jumlah stok"
                    required>

            </div>

            <!-- DESKRIPSI -->
            <div class="mb-6">

                <label class="form-label">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    class="form-input"
                    placeholder="Tuliskan deskripsi buku"
                    required>{{ old('deskripsi') }}</textarea>

            </div>

            <!-- TOMBOL -->
            <div class="flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="btn-save">
                    💗 Simpan Produk
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

        <!-- FOOTER -->
        <div class="text-center mt-8 pt-5 border-t border-pink-100">

            <p class="text-sm text-pink-400">
                🌷 Toko Buku | Tambahkan Koleksi Buku Favorit
            </p>

        </div>

    </div>

</body>
</html>