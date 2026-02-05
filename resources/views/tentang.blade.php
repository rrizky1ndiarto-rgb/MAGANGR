<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kampus | Politeknik NSC Surabaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nsc-blue: #003366;
            --nsc-orange: #f39c12;
            --nsc-light: #f8fafc;
            --text-main: #2d3436;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: var(--text-main); background: #fff; line-height: 1.8; }

        /* Header Navigation */
        header {
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }
        .logo { font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--nsc-blue); font-size: 1.2rem; }
        nav a { text-decoration: none; color: var(--text-main); margin-left: 25px; font-weight: 600; font-size: 0.9rem; }
        nav a:hover { color: var(--nsc-orange); }

        /* Profil Header */
        .profile-hero {
            padding: 80px 8%;
            background: var(--nsc-light);
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .hero-title h1 { font-family: 'Outfit'; font-size: 3.5rem; color: var(--nsc-blue); line-height: 1.1; margin-bottom: 20px; }
        .hero-title .badge { background: var(--nsc-orange); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }

        /* Content Section */
        .content-section { padding: 100px 8%; display: grid; grid-template-columns: 1fr 2fr; gap: 80px; }
        .side-info h2 { font-family: 'Outfit'; font-size: 2rem; color: var(--nsc-blue); position: sticky; top: 100px; }
        .main-text p { margin-bottom: 25px; font-size: 1.1rem; color: #4b5563; }

        /* Visi Misi Box */
        .vision-mission {
            background: var(--nsc-blue);
            color: white;
            padding: 80px 8%;
            border-radius: 0 100px 0 100px;
            margin: 40px 8%;
        }
        .vm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; }
        .vm-grid h3 { font-family: 'Outfit'; color: var(--nsc-orange); margin-bottom: 15px; font-size: 1.8rem; }

        /* Biaya Summary Section (Minimalist) */
        #biaya { padding: 80px 8%; text-align: center; }
        .biaya-teaser {
            border: 2px solid var(--nsc-blue);
            padding: 40px;
            display: inline-block;
            max-width: 600px;
            border-radius: 20px;
        }

        /* Footer */
        footer { background: #1a202c; color: #a0aec0; padding: 60px 8% 30px; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
        .footer-grid h4 { color: white; margin-bottom: 20px; }

        @media (max-width: 768px) {
            .profile-hero, .content-section, .vm-grid { grid-template-columns: 1fr; }
            .hero-title h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">POLITEKNIK <span style="color:var(--nsc-orange)">NSC</span></div>
        <nav>
            <a href="halaman">Beranda</a>
            <a href="tentang">Tentang Kami</a>
            <a href="program-studi">Program Studi</a>
            <a href="biaya">Biaya</a>
        </nav>
    </header>

    <section class="profile-hero">
        <div class="hero-title">
            <span class="badge">Estd. 1997</span>
            <h1>Lebih Dekat dengan Politeknik NSC</h1>
            <p>Pusat pendidikan vokasi unggulan di Surabaya yang mencetak tenaga ahli profesional siap kerja.</p>
        </div>
        <div class="hero-img">
            <img src="https://images.unsplash.com/photo-1523240715632-6103498a2600?q=80&w=1470" alt="Kampus NSC" style="width:100%; border-radius: 30px; filter: grayscale(30%);">
        </div>
    </section>

    <section class="content-section" id="tentang">
        <div class="side-info">
            <h2>Membangun Kompetensi</h2>
        </div>
        <div class="main-text">
            <p>Politeknik NSC Surabaya didirikan dengan komitmen kuat untuk menjawab tantangan dunia industri yang membutuhkan sumber daya manusia dengan keahlian praktis yang mumpuni.</p>
            <p>Berbeda dengan pendidikan akademik yang berfokus pada teori, kami menerapkan metode <b>Learning by Doing</b>. Setiap kurikulum yang kami jalankan telah disinkronisasi dengan kebutuhan terkini dari mitra industri kami.</p>
            <p>Berlokasi strategis di pusat kota Surabaya, kami terus berinovasi dalam memberikan fasilitas laboratorium terbaik guna menunjang proses pembelajaran mahasiswa di setiap Program Studi.</p>
        </div>
    </section>

    <section class="vision-mission">
        <div class="vm-grid">
            <div>
                <h3>Visi Kami</h3>
                <p>Menjadi perguruan tinggi vokasi yang unggul dan diakui secara nasional dalam menghasilkan lulusan yang profesional dan berjiwa wirausaha.</p>
            </div>
            <div>
                <h3>Misi Kami</h3>
                <p>Menyelenggarakan pendidikan praktis berkualitas tinggi, menjalin kerjasama strategis dengan industri, serta mengembangkan inovasi terapan yang bermanfaat bagi masyarakat.</p>
            </div>
        </div>
    </section>

    <section id="biaya">
        <div class="biaya-teaser">
            <h2 style="font-family:'Outfit'; color:var(--nsc-blue)">Transparansi Biaya</h2>
            <p style="margin: 15px 0;">Kami percaya pendidikan berkualitas harus bisa diakses semua kalangan. Politeknik NSC menawarkan sistem pembayaran bulanan tanpa bunga.</p>
            <a href="#" style="color:var(--nsc-orange); font-weight:bold; text-decoration:none;">Lihat Tabel Biaya &rarr;</a>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <h4>Alamat Kampus</h4>
                <p>Jl. Ngagel Jaya No. 123<br>Surabaya, Jawa Timur</p>
            </div>
            <div>
                <h4>Program Diploma 3</h4>
                <p>• Akuntansi</p>
                <p>• Manajemen Informatika</p>
                <p>• Administrasi Niaga</p>
                <p>• Perhotelan</p>
            </div>
            <div>
                <h4>Media Sosial</h4>
                <p><i class="fab fa-instagram"></i> @politekniknsc</p>
                <p><i class="fab fa-whatsapp"></i> 0812-3235-3344</p>
            </div>
        </div>
        <div style="margin-top:50px; text-align:center; font-size:0.8rem;">
            &copy; 2026 Politeknik NSC Surabaya.
        </div>
    </footer>

</body>
</html>