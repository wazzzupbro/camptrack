
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Perlengkapan - CAMPTRACK</title>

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
            padding: 40px 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .logo span {
            color: #d78e50;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #00000008;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subjudul {
            color: #888;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 15px;
        }

        textarea {
            height: 110px;
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            background: #214b37;
            color: white;
            padding: 13px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        .kembali {
            background: #eee;
            color: #244b39;
            margin-right: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        CAMP<span>TRACK.</span>
    </div>

    <div class="card">

        <h1>Tambah Perlengkapan</h1>
        <p class="subjudul">
            Masukkan informasi barang camping yang ingin disewakan.
        </p>

        @if($errors->any())
            <div style="color:#c0392b; margin-bottom:20px;">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('admin.perlengkapan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <label>Nama Barang</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Contoh: Tenda Dome 2 Orang"
                   required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Kategori</label>
            <select name="category" required>
                <option value="">Pilih kategori</option>
                <option value="Tenda">Tenda</option>
                <option value="Tas">Tas Carrier</option>
                <option value="Perlengkapan Tidur">Perlengkapan Tidur</option>
                <option value="Alat Masak">Alat Masak</option>
                <option value="Peralatan Lainnya">Peralatan Lainnya</option>
            </select>

            <label>Deskripsi Barang</label>
            <textarea name="description"
                      placeholder="Jelaskan kondisi dan kegunaan barang..."
                      required>{{ old('description') }}</textarea>

            <label>Harga Sewa per Hari (Rp)</label>
            <input type="number" name="price_per_day"
                   value="{{ old('price_per_day') }}"
                   min="0" placeholder="35000" required>

            <label>Jumlah Stok</label>
            <input type="number" name="stock"
                   value="{{ old('stock') }}"
                   min="0" placeholder="5" required>

            <label>Foto Barang</label>
            <input type="file" name="image"
                   accept="image/*">

            <a href="{{ route('admin.perlengkapan.index') }}"
               class="btn kembali">
                Kembali
            </a>

            <button type="submit" class="btn">
                Simpan Barang
            </button>

        </form>

    </div>
</div>

</body>
</html>
