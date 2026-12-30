
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAMPTRACK — Your Outdoor Journey Starts Here</title>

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
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #263b2e;
        }

        nav {
            min-height: 78px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f7f5ef;
            flex-wrap: wrap;
            gap: 15px;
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
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #425448;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover {
            color: #c17c43;
        }

        .nav-button {
            background: #254b36;
            color: white !important;
            padding: 12px 22px;
            border-radius: 5px;
        }

        .hero {
            margin: 0 4%;
            min-height: 540px;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(13,35,24,.88), rgba(13,35,24,.18)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=1800')
                center/cover;
        }

        .hero-content {
            padding: 70px 8%;
            max-width: 690px;
            color: white;
        }

        .eyebrow {
            color: #e6b47d;
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 68px);
            line-height: 1.12;
            margin-bottom: 22px;
        }

        .hero p {
            color: #e1e8e1;
            line-height: 1.8;
            font-size: 15px;
            max-width: 480px;
            margin-bottom: 30px;
        }

        .button {
            display: inline-block;
            padding: 15px 26px;
            border-radius: 5px;
            background: #d18b52;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .button:hover {
            background: #bd7942;
        }

        .section {
            padding: 85px 8%;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 35px;
            gap: 20px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-top: 10px;
        }

        .section-heading p {
            color: #7a857c;
            font-size: 14px;
            line-height: 1.7;
        }

        .small-label {
            color: #b77b47;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 9px;
            overflow: hidden;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px #263b2e12;
        }

        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info {
            padding: 22px;
        }

        .product-info h3 {
            font-size: 18px;
            margin-bottom: 9px;
        }

        .product-info p {
            font-size: 13px;
            color: #879087;
            margin-bottom: 18px;
        }

        .price {
            color: #315c40;
            font-size: 17px;
            font-weight: 800;
        }

        .price small {
            color: #929b92;
            font-size: 12px;
            font-weight: 400;
        }

        .destination {
            background: #e9eee5;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px;
        }

        .destination img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 9px;
        }

        .destination h2 {
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            margin: 15px 0;
        }

        .destination p {
            color: #69786b;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        footer {
            padding: 45px 8%;
            background: #1e3d2c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        footer p {
            color: #c5d0c6;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            nav {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .hero {
                margin: 0 3%;
                min-height: 480px;
            }

            .hero-content {
                padding: 45px 7%;
            }

            .section {
                padding: 60px 6%;
            }

            .section-heading {
                align-items: start;
                flex-direction: column;
            }

            .products {
                grid-template-columns: 1fr;
            }

            .destination {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .destination img {
                height: 250px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION UTAMA -->
    <nav>
        <div class="logo">CAMP<span>TRACK.</span></div>

        <div class="nav-links">
            <a href="/">Beranda</a>

            <a href="/perlengkapan">Perlengkapan</a>

            <a href="/admin/perlengkapan">Kelola Barang</a>

            <a href="/admin/penyewaan">Data Penyewaan</a>

            <a href="/#about">Tentang Kami</a>

            <a href="/perlengkapan" class="nav-button">
                Mulai Sewa
            </a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">

            <div class="eyebrow">
                EXPLORE THE OUTDOORS
            </div>

            <h1>Your Next Adventure Starts Here.</h1>

            <p>
                Discover the beauty of nature and prepare your next
                outdoor journey with reliable camping equipment.
                Everything you need, all in one place.
            </p>

            <a href="/perlengkapan" class="button">
                Explore Equipment →
            </a>

        </div>
    </section>

    <!-- EQUIPMENT SECTION -->
    <section class="section" id="equipment">

        <div class="section-heading">
            <div>
                <div class="small-label">OUR COLLECTION</div>

                <h2>Gear Up for Adventure.</h2>

                <p>
                    Find the right equipment for your next outdoor experience.
                </p>
            </div>

            <a href="/perlengkapan"
               style="text-decoration:none;color:#315c40;font-size:14px;font-weight:700;">
                View All Equipment →
            </a>
        </div>

        <div class="products">

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800"
                    alt="Camping Tent">

                <div class="product-info">
                    <h3>Camping Tent</h3>

                    <p>
                        Comfortable shelter for your outdoor journey.
                    </p>

                    <div class="price">
                        Rp35.000 <small>/ day</small>
                    </div>
                </div>
            </div>

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1551632811-561732d1e306?w=800"
                    alt="Hiking Backpack">

                <div class="product-info">
                    <h3>Hiking Backpack</h3>

                    <p>
                        Carry your essentials with ease and comfort.
                    </p>

                    <div class="price">
                        Rp25.000 <small>/ day</small>
                    </div>
                </div>
            </div>

            <div class="product-card">
                <img
                    src="https://images.unsplash.com/photo-1473448912268-2022ce9509d8?w=800"
                    alt="Outdoor Gear">

                <div class="product-info">
                    <h3>Outdoor Essentials</h3>

                    <p>
                        Complete your camping preparation.
                    </p>

                    <div class="price">
                        Rp15.000 <small>/ day</small>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- DESTINATION SECTION -->
    <section class="section destination" id="destination">

        <div>
            <div class="small-label">
                FIND YOUR NEXT DESTINATION
            </div>

            <h2>Discover the Beauty of Mount Sibayak.</h2>

            <p>
                Plan your next adventure to Mount Sibayak,
                North Sumatra. Explore destination information
                and prepare your outdoor journey with CAMPTRACK.
            </p>

            <a href="/perlengkapan" class="button">
                Explore Equipment →
            </a>
        </div>

        <img
            src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1000"
            alt="Mountain landscape">

    </section>

    <!-- FOOTER -->
    <footer id="about">

        <div class="logo" style="color:white;">
            CAMP<span>TRACK.</span>
        </div>

        <p>Your outdoor journey starts here.</p>

        <p>© 2026 CAMPTRACK. All rights reserved.</p>

    </footer>

</body>
</html>
