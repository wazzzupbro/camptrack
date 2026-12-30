
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perlengkapan - CAMPTRACK</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f4ed;
            margin: 0;
            padding: 40px 20px;
            color: #214b39;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 18px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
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

        a {
            color: #b47b43;
            text-decoration: none;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Edit Perlengkapan</h1>
        <p>Ubah informasi barang camping.</p>

        <form action="{{ route('admin.perlengkapan.update', $perlengkapan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>Nama Barang</label>
            <input type="text" name="name"
                   value="{{ old('name', $perlengkapan->name) }}" required>

            <label>Kategori</label>
            <input type="text" name="category"
                   value="{{ old('category', $perlengkapan->category) }}" required>

            <label>Deskripsi Barang</label>
            <textarea name="description" rows="4" required>{{ old('description', $perlengkapan->description) }}</textarea>

            <label>Harga Sewa per Hari</label>
            <input type="number" name="price_per_day"
                   value="{{ old('price_per_day', $perlengkapan->price_per_day) }}" required>

            <label>Jumlah Stok</label>
            <input type="number" name="stock"
                   value="{{ old('stock', $perlengkapan->stock) }}" required>

            <label>Foto Barang</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Simpan Perubahan</button>

            <a href="{{ route('admin.perlengkapan.index') }}">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
