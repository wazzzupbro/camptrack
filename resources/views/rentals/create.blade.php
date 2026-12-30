
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyewaan - CAMPTRACK</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            color: #204b39;
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .logo span {
            color: #d58b4c;
        }

        .form-card {
            background: white;
            padding: 40px;
            border-radius: 18px;
        }

        h1 {
            margin-top: 0;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 20px 0 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .barang {
            background: #f5f4ed;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #204b39;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #173a2b;
        }

        .kembali {
            display: block;
            margin-top: 20px;
            color: #b77b42;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="logo">CAMP<span>TRACK.</span></div>

    <div class="form-card">

        <h1>Form Penyewaan</h1>

        <p class="subtitle">
            Lengkapi data berikut untuk mengajukan penyewaan perlengkapan camping.
        </p>

        <div class="barang">
            <strong>Barang yang dipilih:</strong>
            <h3>{{ $equipment->name }}</h3>
            <p>Rp{{ number_format($equipment->price_per_day, 0, ',', '.') }} / hari</p>
        </div>

        <form action="{{ route('rental.store') }}" method="POST">
            @csrf

            <input type="hidden" name="equipment_id"
                   value="{{ $equipment->id }}">

            <label>Nama Penyewa</label>
            <input type="text" name="nama_penyewa"
                   placeholder="Masukkan nama lengkap" required>

            <label>Nomor WhatsApp</label>
            <input type="text" name="no_whatsapp"
                   placeholder="Contoh: 08123456789" required>

            <label>Tanggal Mulai Sewa</label>
            <input type="date" name="tanggal_mulai" required>

            <label>Tanggal Selesai Sewa</label>
            <input type="date" name="tanggal_selesai" required>

            <label>Jumlah Barang</label>
            <input type="number" name="jumlah"
                   min="1" value="1" required>

            <button type="submit">
                Ajukan Penyewaan
            </button>
        </form>

        <a href="/perlengkapan" class="kembali">
            ← Kembali ke daftar perlengkapan
        </a>

    </div>
</div>
</body>
</html>
