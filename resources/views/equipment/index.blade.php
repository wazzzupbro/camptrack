
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perlengkapan Camping | CAMPTRACK</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f7f5ef;
            color: #263b2e;
            font-family: 'DM Sans', sans-serif;
        }

        nav {
            min-height: 78px;
            padding: 15px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            background: #f7f5ef;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #254b36;
        }

        .logo span {
            color: #d18b52;
        }

        .nav-links {
            display: flex;
            gap: 22px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #425448;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #d18b52;
        }

        .nav-button {
            background: #254b36;
            color: white !important;
            padding: 12px 20px;
            border-radius: 5px;
        }

        .banner {
            margin: 25px 5%;
            padding: 65px 7%;
            border-radius: 10px;
            background:
                linear-gradient(90deg, rgba(18,48,32,.9), rgba(18,48,32,.4)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=1600') center/cover;
            color: white;
        }

        .banner small {
            color: #e4ad78;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: 45px;
            margin: 15px 0;
        }

        .banner p {
            font-size: 14px;
            line-height: 1.8;
            color: #e2e8e1;
            max-width: 500px;
        }

        .catalog {
            padding: 55px 8% 90px;
        }

        .heading small {
            color: #b77b47;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin: 10px 0;
        }

        .heading p {
            color: #7a857c;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 9px;
            overflow: hidden;
            transition: .25s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px #263b2e12;
        }

        .card img {
            width: 100%;
            height: 225px;
            object-fit: cover;
        }

        .card-content {
            padding: 22px;
        }

        .category {
            color: #b77b47;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card h3 {
            font-size: 19px;
            margin: 10px 0;
        }

        .description {
            color: #818a81;
            font-size: 13px;
            line-height: 1.7;
            min-height: 44px;
        }

        .card-bottom {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eeeeea;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .price {
            font-size: 16px;
            color: #315c40;
            font-weight: 800;
        }

        .price small {
            font-size: 11px;
            color: #929b92;
            font-weight: 400;
        }

        .stock {
            font-size: 11px;
            color: #64806b;
        }

        .rent-button {
            display: block;
            margin-top: 20px;
            padding: 12px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            background: #254b36;
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .rent-button:hover {
            background: #d18b52;
        }

        .rent-button.disabled {
            background: #999;
            pointer-events: none;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            border-radius: 10px;
            text-align: center;
            color: #7a857c;
            grid-column: 1 / -1;
        }

        footer {
            background: #1e3d2c;
            padding: 35px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        footer p {
            font-size: 12px;
            color: #c5d0c6;
        }

        @media(max-width: 768px) {
            .products {
                grid-template-columns: 1fr;
            }

            .banner h1 {
                font-size: 34px;
            }

            .nav-links {
                gap: 12px;
            }

            nav {
                padding: 18px 5%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav>
        <div class="logo">CAMP<span>TRACK.</span></div>

        <div class="nav-links">
            <a href="/">Beranda</a>
            <a href="/perlengkapan">Perlengkapan</a>
            <a href="/#destination">Destinasi</a>
            <a href="/#about">Tentang Kami</a>
            <a href="/admin/perlengkapan">Admin</a>
            <a href="/admin/penyewaan">Penyewaan</a>
        </div>
    </nav>

    <!-- BANNER -->
    <section class="banner">
        <small>PERLENGKAPAN OUTDOOR</small>

        <h1>Persiapkan Petualanganmu.</h1>

        <p>
            Temukan berbagai perlengkapan camping yang bisa
            kamu sewa sesuai kebutuhan perjalanan.
            Tidak perlu membeli, cukup sewa dan nikmati petualanganmu.
        </p>
    </section>

    <!-- CATALOG -->
    <section class="catalog">

        <div class="heading">
            <small>KOLEKSI KAMI</small>

            <h2>Perlengkapan Camping</h2>

            <p>
                Pilih perlengkapan yang kamu butuhkan
                untuk menemani perjalananmu.
            </p>
        </div>

        <div class="products">

            @forelse ($equipments as $equipment)

                <div class="card">

                    <img
                        src="{{ $equipment->image
                            ? asset('storage/' . $equipment->image)
                            : 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800' }}"
                        alt="{{ $equipment->name }}"
                    >

                    <div class="card-content">

                        <div class="category">
                            {{ $equipment->category }}
                        </div>

                        <h3>{{ $equipment->name }}</h3>

                        <p class="description">
                            {{ $equipment->description ?? 'Perlengkapan untuk menemani kegiatan outdoor kamu.' }}
                        </p>

                        <div class="card-bottom">

                            <div class="price">
                                Rp{{ number_format($equipment->price_per_day, 0, ',', '.') }}
                                <small>/ hari</small>
                            </div>

                            <div class="stock">
                                Stok: {{ $equipment->stock }}
                            </div>

                        </div>

                        @if ($equipment->stock > 0)
                            <a
                                href="{{ url('/sewa/' . $equipment->id) }}"
                                class="rent-button"
                            >
                                Sewa Sekarang →
                            </a>
                        @else
                            <span class="rent-button disabled">
                                Stok Habis
                            </span>
                        @endif

                    </div>
                </div>

            @empty

                <div class="empty">
                    <h3>Belum ada perlengkapan tersedia</h3>

                    <p>
                        Daftar perlengkapan akan muncul setelah
                        admin menambahkan barang ke katalog.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

    <!-- FOOTER -->
    <footer id="about">

        <div class="logo" style="color:white;">
            CAMP<span>TRACK.</span>
        </div>

        <p>Temani setiap langkah petualanganmu.</p>

        <p>© 2026 CAMPTRACK</p>

    </footer>

</body>
</html>
