
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyewaan - CAMPTRACK</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            padding: 40px 20px;
            color: #214b39;
        }
        .card {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
        }
        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        button {
            margin-top: 25px;
            padding: 14px 25px;
            background: #214b39;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .error { color: #bd4545; }
    </style>
</head>
<body>
<div class="card">
    <h1>Form Penyewaan</h1>
    <p>Lengkapi data berikut untuk mengajukan penyewaan.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h3>{{ $perlengkapan->name }}</h3>
    <p>Harga: Rp{{ number_format($perlengkapan->price_per_day, 0, ',', '.') }} / hari</p>
    <p>Stok: {{ $perlengkapan->stock }}</p>

    <form action="{{ route('rental.store') }}" method="POST">
        @csrf

        <input type="hidden" name="equipment_id"
               value="{{ $perlengkapan->id }}">

        <label>Nama Penyewa</label>
        <input type="text" name="nama_penyewa" required>

        <label>Nomor WhatsApp</label>
        <input type="text" name="no_whatsapp" required>

        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai"
               min="{{ date('Y-m-d') }}" required>

        <label>Tanggal Pengembalian</label>
        <input type="date" name="tanggal_selesai"
               min="{{ date('Y-m-d') }}" required>

        <label>Jumlah Barang</label>
        <input type="number" name="jumlah"
               min="1" max="{{ $perlengkapan->stock }}" required>

        <button type="submit">Ajukan Penyewaan</button>
    </form>
</div>
</body>
</html>

