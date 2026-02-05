<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB | Politeknik NSC Surabaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nsc-blue: #003366;
            --nsc-orange: #f39c12;
            --nsc-dark: #001a33;
            --white: #ffffff;
            --light-bg: #f8fafc;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; color: #333; line-height: 1.6; }

        /* Top Bar */
        .top-bar {
            background: var(--nsc-dark);
            color: white;
            padding: 8px 8%;
            font-size: 0.8rem;
            display: flex;
            justify-content: space-between;
        }

        /* Header */
        header {
            background: var(--white);
            padding: 10px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky; top: 0; z-index: 1000;
        }

        .brand { display: flex; align-items: center; gap: 15px; }
        .brand img { height: 60px; width: auto; object-fit: contain; } 
        .brand-text h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            color: var(--nsc-blue);
            line-height: 1.2;
            font-weight: 800;
        }
        .brand-text span { color: var(--nsc-orange); display: block; font-size: 0.85rem; font-weight: 600; }

        nav a {
            text-decoration: none;
            color: var(--nsc-blue);
            font-weight: 600;
            margin-left: 25px;
            font-size: 0.9rem;
        }
        nav a:hover { color: var(--nsc-orange); }

        /* Hero Section */
        .hero {
            position: relative;
            height: 70vh;
            background: linear-gradient(rgba(0, 51, 102, 0.75), rgba(0, 51, 102, 0.75)), 
                        url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-text h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 15px;
            font-weight: 800;
        }
        .hero-text p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            font-weight: 300;
        }
        .btn-daftar {
            background: var(--nsc-orange);
            color: white;
            padding: 16px 40px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
            font-size: 1rem;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-daftar:hover { background: #e67e22; transform: translateY(-2px); }

        /* Stats Section */
        .stats {
            padding: 50px 8%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            background: var(--white);
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 { font-size: 2.2rem; color: var(--nsc-blue); font-family: 'Montserrat'; margin-bottom: 5px; }
        .stat-card p { font-size: 0.9rem; color: #666; font-weight: 600; text-transform: uppercase; }

        /* Tentang Section */
        .info-section {
            padding: 80px 8%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .info-img img { width: 100%; border-radius: 12px; }
        .info-content h2 { font-family: 'Montserrat'; font-size: 2rem; color: var(--nsc-blue); margin-bottom: 20px; }
        .info-content p { color: #555; margin-bottom: 20px; text-align: justify; }

        /* Biaya Section */
        .biaya-section {
            padding: 80px 8%;
            background: var(--light-bg);
            text-align: center;
        }
        .biaya-section h2 { font-family: 'Montserrat'; color: var(--nsc-blue); margin-bottom: 20px; }
        .biaya-content { max-width: 700px; margin: 0 auto; color: #555; }

        /* Footer */
        footer {
            background: var(--nsc-dark);
            color: #bdc3c7;
            padding: 60px 8% 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-grid h4 { color: white; margin-bottom: 20px; font-family: 'Montserrat'; }
        .footer-grid p { font-size: 0.9rem; margin-bottom: 10px; }
        
        @media (max-width: 768px) {
            nav { display: none; }
            .info-section { grid-template-columns: 1fr; }
            .hero-text h2 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <span><i class="fas fa-envelope"></i> info@nscsurabaya.ac.id</span>
        <span><i class="fas fa-phone"></i> (031) 5612345</span>
    </div>

    <header>
        <div class="brand">
            <img src="https://th.bing.com/th/id/OIP.kDvKi0rrTrM8tV_MOfM1mAHaHa?rs=1&pid=ImgDetMain" alt="Logo Politeknik NSC">
            <div class="brand-text">
                <h1>POLITEKNIK NSC</h1>
                <span>SURABAYA</span>
            </div>
        </div>
        <nav>
            <a href="#">Beranda</a>
            <a href="tentang">Tentang</a>
            <a href="program-studi">Program Studi</a>
            <a href="biaya">Biaya</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h2>Kuliah Singkat, Cepat Kerja!</h2>
            <p>Penerimaan Mahasiswa Baru Tahun 2026/2027</p>
            <a href="https://wa.me/6281232353344" class="btn-daftar">DAFTAR SEKARANG</a>
        </div>
    </section>

    <section class="stats">
        <div class="stat-card">
            <h3>1.200+</h3>
            <p>Mahasiswa Aktif</p>
        </div>
        <div class="stat-card">
            <h3>92%</h3>
            <p>Penyerapan Kerja</p>
        </div>
        <div class="stat-card">
            <h3>150+</h3>
            <p>Kemitraan Perusahaan</p>
        </div>
        <div class="stat-card">
            <h3>BAN-PT</h3>
            <p>Akreditasi Kampus</p>
        </div>
    </section>

    <section class="info-section" id="tentang">
        <div class="info-img">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1500" alt="Kampus NSC">
        </div>
        <div class="info-content">
            <h2>Tentang Politeknik NSC Surabaya</h2>
            <p>Politeknik NSC Surabaya hadir sebagai lembaga pendidikan tinggi vokasi yang berfokus pada keahlian praktis. Kami memahami bahwa dunia kerja membutuhkan tenaga terampil yang siap pakai, bukan sekadar teori.</p>
            <p>Dengan kurikulum yang disusun bersama industri, kami menjamin setiap mahasiswa mendapatkan pengalaman belajar yang relevan. Lulusan NSC dibekali sertifikasi kompetensi yang diakui secara nasional.</p>
        </div>
    </section>

    <section class="biaya-section" id="biaya">
        <h2>Informasi Biaya Pendidikan</h2>
        <div class="biaya-content">
            <p>Dapatkan rincian biaya kuliah yang transparan dengan berbagai pilihan skema pembayaran dan beasiswa menarik untuk tahun akademik 2026/2027.</p>
        </div>
    </section>

    <footer id="prodi">
        <div class="footer-grid">
            <div>
                <h4>Program Studi</h4>
                <p>• D3 Akuntansi</p>
                <p>• D3 Manajemen Informatika</p>
                <p>• D3 Administrasi Niaga</p>
                <p>• D3 Perhotelan</p>
            </div>
            <div>
                <h4>Kontak Resmi</h4>
                <p><i class="fas fa-map-marker-alt"></i> Jl. Ngagel No. 123, Surabaya</p>
                <p><i class="fas fa-phone"></i> (031) 5612345</p>
                <p><i class="fab fa-whatsapp"></i> 0812-3235-3344 (Humas)</p>
            </div>
            <div>
                <h4>Media Sosial</h4>
                <p><i class="fab fa-instagram"></i> @politekniknsc</p>
                <p><i class="fab fa-facebook"></i> Politeknik NSC Surabaya</p>
            </div>
        </div>
        <div style="text-align: center; border-top: 1px solid #333; padding-top: 20px; font-size: 0.8rem;">
            &copy; 2026 Politeknik NSC Surabaya. All Rights Reserved.
        </div>
    </footer>

</body>
</html>