
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penyewaan | CAMPTRACK</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 6%;
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            color: #204b39;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .logo span {
            color: #d58b4c;
        }

        nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 55px;
        }

        nav a {
            text-decoration: none;
            color: #204b39;
            font-weight: bold;
        }

        nav a:hover {
            color: #d58b4c;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 35px;
        }

        .table-box {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th {
            background: #204b39;
            color: white;
            padding: 20px 15px;
            text-align: left;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #eee;
        }

        .status {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            background: #fff0d5;
            color: #a66a21;
            font-size: 13px;
        }

        .kosong {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #204b39;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        footer {
            text-align: center;
            color: #999;
            margin-top: 65px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="logo">
        CAMP<span>TRACK.</span>
    </div>

    <nav>
        <a href="/">Beranda</a>
        <a href="/perlengkapan">Katalog</a>
        <a href="/admin/perlengkapan">Kelola Perlengkapan</a>
        <a href="/admin/penyewaan">Data Penyewaan</a>
        <a href="/riwayat-penyewaan">Riwayat Penyewaan</a>
    </nav>

    <h1>Riwayat Penyewaan</h1>

    <p class="subtitle">
        Lihat seluruh riwayat pengajuan penyewaan perlengkapan camping.
    </p>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Penyewa</th>
                    <th>WhatsApp</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rentals as $rental)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $rental->nama_penyewa }}</td>
                        <td>{{ $rental->no_whatsapp }}</td>
                        <td>{{ $rental->equipment->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_mulai)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_selesai)->format('d-m-Y') }}</td>
                        <td>{{ $rental->jumlah }}</td>
                        <td>
                            Rp{{ number_format($rental->total_harga, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="status">
                                {{ $rental->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="kosong">
                            Belum ada riwayat penyewaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="/perlengkapan" class="back">
        ← Kembali ke Katalog
    </a>

    <footer>
        © 2026 CAMPTRACK. Temani setiap langkah petualanganmu.
    </footer>

</body>
</html>
