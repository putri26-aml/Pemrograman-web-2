<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Mabook</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            margin:40px;
            color:#555;
        }

        .header{
            text-align:center;
            margin-bottom:30px;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
            color:#ec4899;
        }

        .sub{
            color:#777;
            font-size:12px;
            margin-top:5px;
        }

        hr{
            border:0;
            height:2px;
            background:#f9a8d4;
            margin-top:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:25px;
        }

        th{
            background:#fbcfe8;
            color:#9d174d;
        }

        th,
        td{
            border:1px solid #f9a8d4;
            padding:10px;
            font-size:12px;
        }

        tr:nth-child(even){
            background:#fff5f8;
        }

        .footer{
            margin-top:30px;
            text-align:right;
            font-size:11px;
            color:#888;
        }

    </style>

</head>

<body>

    <div class="header">

        <div class="logo">
            MABOOK
        </div>

        <h2>
            Laporan Data Produk
        </h2>

        <div class="sub">
            Sistem Manajemen Buku
        </div>

        <hr>

    </div>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Nama Buku</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($products as $product)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $product->nama_barang }}
                </td>

                <td>
                    Rp {{ number_format($product->harga,0,',','.') }}
                </td>

                <td>
                    {{ $product->stock }}
                </td>

                <td>
                    {{ \Illuminate\Support\Str::limit($product->deskripsi, 100) }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="footer">

        Dicetak otomatis oleh Sistem Mabook

    </div>

</body>
</html>