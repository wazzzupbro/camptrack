
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan - CAMPTRACK</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            color: #204b39;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 55px;
        }

        .logo span { color: #d58b4c; }

        h1 { font-size: 36px; }

        .subtitle {
            color: #888;
            margin-bottom: 35px;
        }

        .navigation {
            display: flex;
            gap: 20px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .navigation a {
            color: #204b39;
            text-decoration: none;
            font-weight: bold;
        }

        .navigation a:hover { color: #d58b4c; }

        .table-box {
            background: white;
            border-radius: 15px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1100px;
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

        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
            color: #204b39;
            background: white;
            cursor: pointer;
        }

        .success {
            background: #dff0df;
            color: #24613b;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .kosong {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            color: #999;
        }

        @media(max-width: 600px) {
            body { padding: 20px; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        CAMP<span>TRACK.</span>
    </div>

    <div class="navigation">
        <a href="/">Beranda</a>
        <a href="/perlengkapan">Katalog</a>
        <a href="/admin/perlengkapan">Kelola Perlengkapan</a>
        <a href="/admin/penyewaan">Data Penyewaan</a>
    </div>

    <h1>Data Penyewaan</h1>

    <p class="subtitle">
        Pantau dan kelola seluruh pengajuan penyewaan perlengkapan camping.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="success">
            {{ $errors->first() }}
        </div>
    @endif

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

                @forelse($rentals as $rental)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $rental->nama_penyewa }}</td>

                    <td>{{ $rental->no_whatsapp }}</td>

                    <td>
                        {{ $rental->equipment->name ?? '-' }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($rental->tanggal_mulai)->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($rental->tanggal_selesai)->format('d-m-Y') }}
                    </td>

                    <td>{{ $rental->jumlah }}</td>

                    <td>
                        Rp{{ number_format($rental->total_harga, 0, ',', '.') }}
                    </td>

                    <td>
                        <form
                            action="{{ route('admin.penyewaan.status', $rental->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <select name="status" onchange="this.form.submit()">

                                <option value="Menunggu"
                                    {{ $rental->status == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="Disetujui"
                                    {{ $rental->status == 'Disetujui' ? 'selected' : '' }}>
                                    Disetujui
                                </option>

                                <option value="Ditolak"
                                    {{ $rental->status == 'Ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                                <option value="Selesai"
                                    {{ $rental->status == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>
                        </form>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="9" class="kosong">
                        Belum ada data penyewaan.
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <footer>
        © 2026 CAMPTRACK. Temani setiap langkah petualanganmu.
    </footer>

</div>

</body>
</html>
