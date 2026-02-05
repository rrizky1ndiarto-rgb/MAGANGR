<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creative Agency | Landing Page</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            line-height: 1.6;
            color: #333;
            scroll-behavior: smooth;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            background: #fff;
            position: sticky;
            top: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4a90e2;
        }

        .nav-links {
            list-style: none;
            display: flex;
        }

        .nav-links li {
            margin-left: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #4a90e2;
        }

        /* Hero Section */
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
        }

        .btn {
            padding: 12px 30px;
            background: #4a90e2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #357abd;
        }

        /* Services Section */
        .services {
            padding: 80px 10%;
            text-align: center;
        }

        .services h2 {
            margin-bottom: 40px;
            font-size: 2.5rem;
        }

        .services-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .service-box {
            flex: 1;
            min-width: 250px;
            padding: 30px;
            border: 1px solid #eee;
            border-radius: 10px;
            transition: 0.3s;
        }

        .service-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .service-box i {
            font-size: 40px;
            color: #4a90e2;
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 40px 0;
            margin-top: 50px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .nav-links { display: none; } /* Sederhananya kita sembunyikan nav di mobile */
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">CREATIVE.</div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#services">Layanan</a></li>
            <li><a href="#">Portofolio</a></li>
            <li><a href="#">Kontak</a></li>
        </ul>
    </nav>

    <section class="hero">
        <h1>Bangun Masa Depan Digital Anda</h1>
        <p>Kami membantu bisnis tumbuh lebih cepat dengan solusi desain dan teknologi yang inovatif.</p>
        <a href="#services" class="btn">Mulai Sekarang</a>
    </section>

    <section class="services" id="services">
        <h2>Layanan Kami</h2>
        <div class="services-container">
            <div class="service-box">
                <h3>Web Design</h3>
                <p>Tampilan website modern yang responsif dan memanjakan mata pengguna.</p>
            </div>
            <div class="service-box">
                <h3>Digital Marketing</h3>
                <p>Strategi tepat sasaran untuk meningkatkan penjualan bisnis Anda.</p>
            </div>
            <div class="service-box">
                <h3>Branding</h3>
                <p>Membangun identitas brand yang kuat dan mudah diingat oleh konsumen.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Creative Agency. All rights reserved.</p>
    </footer>

</body>
</html>