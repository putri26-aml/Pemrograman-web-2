<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Bukti Transaksi Mabook</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333333;
            background: white;
        }

        .header {
            background: #fce7f3;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            border: 1px solid #f9a8d4;
        }

        .header h1 {
            color: #db2777;
            font-size: 28px;
            margin: 0;
        }

        .header p {
            color: #be185d;
            margin-top: 8px;
        }

        .title {
            text-align: center;
            color: #db2777;
            font-size: 20px;
            margin-top: 30px;
            margin-bottom: 25px;
        }

        .info {
            margin-bottom: 25px;
            line-height: 2;
        }

        .info strong {
            color: #9d174d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #fbcfe8;
            color: #831843;
            padding: 12px;
            border: 1px solid #f9a8d4;
        }

        td {
            padding: 12px;
            border: 1px solid #fbcfe8;
            text-align: center;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            text-align: center;
            margin-top: 25px;
            border-radius: 10px;
            font-weight: bold;
        }

        .footer {
            margin-top: 45px;
            text-align: center;
            color: #be185d;
            border-top: 1px solid #fbcfe8;
            padding-top: 20px;
        }

        .footer p {
            margin: 5px;
        }
    </style>
</head>

<body>

    <!-- HEADER TOKO -->
    <div class="header">

        <h1>MABOOK</h1>

        <p>Sistem Manajemen Buku</p>

        <p>Bukti Transaksi Penjualan Buku</p>

    </div>

    <!-- JUDUL -->
    <h2 class="title">
        BUKTI TRANSAKSI
    </h2>

    <!-- INFORMASI TRANSAKSI -->
    <div class="info">

        <strong>Nomor Transaksi:</strong>
        TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}
        <br>

        <strong>Tanggal Transaksi:</strong>
        {{ $transaction->created_at->format('d-m-Y') }}
        <br>

        <strong>Waktu:</strong>
        {{ $transaction->created_at->format('H:i') }}
        <br>

        <strong>Status:</strong>
        Selesai

    </div>

    <!-- TABEL TRANSAKSI -->
    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Buku</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>

                <td>
                    {{ $transaction->product?->nama_barang ?? 'Produk telah dihapus' }}
                </td>

                <td>
                    {{ $transaction->qty }} Buku
                </td>
            </tr>
        </tbody>

    </table>

    <!-- TOTAL BUKU -->
    <table>
        <tr>
            <th>Total Buku</th>
            <td>
                {{ $transaction->qty }} Buku
            </td>
        </tr>
    </table>

    <!-- STATUS -->
    <div class="status">
        TRANSAKSI SELESAI
    </div>

    <!-- FOOTER -->
    <div class="footer">

        <p><strong>Terima kasih telah bertransaksi di Mabook!</strong></p>

        <p>Bukti transaksi ini dibuat melalui Sistem Manajemen Buku Mabook.</p>

        <p>Dokumen ini merupakan bukti pencatatan transaksi.</p>

    </div>

</body>
</html>