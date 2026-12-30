
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Perlengkapan - CAMPTRACK</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            color: #244b39;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 45px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: #d78e50;
        }

        .btn {
            display: inline-block;
            background: #214b37;
            color: white;
            padding: 13px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #173625;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .judul p {
            color: #777;
        }

        .pesan {
            background: #dcebdc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .tabel {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 5px 20px #00000008;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #214b37;
            color: white;
        }

        .edit {
            color: #b87838;
            text-decoration: none;
            font-weight: bold;
            margin-right: 12px;
        }

        .hapus {
            background: #b94b42;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }

        @media(max-width: 600px) {
            body {
                padding: 20px;
            }

            .header {
                flex-wrap: wrap;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">
            CAMP<span>TRACK.</span>
        </div>

        <a href="{{ route('admin.perlengkapan.create') }}" class="btn">
            + Tambah Barang
        </a>
    </div>

    <div class="judul">
        <h1>Kelola Perlengkapan</h1>
        <p>Atur dan pantau perlengkapan camping CAMPTRACK.</p>
    </div>

    @if(session('success'))
        <div class="pesan">
            {{ session('success') }}
        </div>
    @endif

    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga / Hari</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($equipments as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td>
                            Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                        </td>
                        <td>{{ $item->stock }}</td>
                        <td>
                            <a href="{{ route('admin.perlengkapan.edit', $item->id) }}"
                               class="edit">Edit</a>

                            <form action="{{ route('admin.perlengkapan.destroy', $item->id) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" style="text-align:center">
                            Belum ada perlengkapan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
