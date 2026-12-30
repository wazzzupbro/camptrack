
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Perlengkapan | CAMPTRACK</title>
    <style>
        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            color: #214b39;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
        }

        .foto {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .content {
            padding: 35px;
        }

        .kategori {
            color: #bd854d;
            font-weight: bold;
            text-transform: uppercase;
        }

        h1 {
            font-size: 32px;
        }

        .deskripsi {
            color: #777;
            line-height: 1.8;
        }

        .harga {
            font-size: 25px;
            font-weight: bold;
            margin-top: 25px;
        }

        .tombol {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 25px;
            background: #214b39;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    @if($perlengkapan->image)
        <img class="foto"
             src="{{ asset('storage/' . $perlengkapan->image) }}"
             alt="{{ $perlengkapan->name }}">
    @endif

    <div class="content">

        <div class="kategori">
            {{ $perlengkapan->category }}
        </div>

        <h1>{{ $perlengkapan->name }}</h1>

        <p class="deskripsi">
            {{ $perlengkapan->description }}
        </p>

        <div class="harga">
            Rp{{ number_format($perlengkapan->price_per_day, 0, ',', '.') }}
            <small>/ hari</small>
        </div>

        <p>Stok tersedia: {{ $perlengkapan->stock }}</p>

        <a href="{{ url('/perlengkapan') }}" class="tombol">
            Kembali ke Daftar Perlengkapan
        </a>

    </div>
</div>

</body>
</html>

