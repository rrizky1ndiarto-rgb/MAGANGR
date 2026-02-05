<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Studi | Politeknik NSC Surabaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nsc-blue: #002e5d;
            --nsc-gold: #f39c12;
            --nsc-gradient: linear-gradient(135deg, #002e5d 0%, #00509d 100%);
            --white: #ffffff;
            --nsc-dark: #001a33;
        }

        /* Base Styles */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            color: #333;
            line-height: 1.6;
        }

        /* Navigation Header */
        header {
            background: var(--white);
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky; top: 0; z-index: 1000;
        }

        .brand { display: flex; align-items: center; gap: 15px; text-decoration: none; }
        .brand img { height: 50px; width: auto; } 
        .brand-text h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            color: var(--nsc-blue);
            line-height: 1.2;
            font-weight: 800;
        }
        .brand-text span { color: var(--nsc-gold); display: block; font-size: 0.85rem; font-weight: 600; }

        nav a {
            text-decoration: none;
            color: var(--nsc-blue);
            font-weight: 600;
            margin-left: 25px;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        nav a:hover { color: var(--nsc-gold); }

        /* Prodi Header Section (Desain Anda) */
        .prodi-header {
            background: var(--nsc-gradient);
            padding: 80px 5% 120px;
            text-align: center;
            color: white;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }

        .prodi-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.5rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Container & Cards (Desain Anda) */
        .container {
            max-width: 1200px;
            margin: -60px auto 80px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .card-prodi {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: 0.4s;
            display: flex;
            flex-direction: column;
        }

        .card-prodi:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .img-container {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #eee;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .card-prodi:hover .img-container img {
            transform: scale(1.1);
        }

        .badge-jenjang {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.75rem;
            color: white;
            z-index: 10;
        }

        .bg-d3 { background: #e67e22; }
        .bg-d4 { background: #2980b9; }

        .content {
            padding: 25px;
            flex-grow: 1;
        }

        .content h3 {
            margin: 0 0 10px;
            color: var(--nsc-blue);
            font-family: 'Montserrat', sans-serif;
            font-size: 1.25rem;
        }

        .content p {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.6;
        }

        .footer-card {
            padding: 15px 25px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-detail {
            color: var(--nsc-blue);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* Simple Footer */
        footer {
            background: var(--nsc-dark);
            color: #bdc3c7;
            padding: 40px 8% 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            nav { display: none; }
            .prodi-header h1 { font-size: 1.8rem; }
            .container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header>
        <a href="#" class="brand">
            <img src="https://th.bing.com/th/id/OIP.kDvKi0rrTrM8tV_MOfM1mAHaHa?rs=1&pid=ImgDetMain" alt="Logo NSC">
            <div class="brand-text">
                <h1>POLITEKNIK NSC</h1>
                <span>SURABAYA</span>
            </div>
        </a>
        <nav>
            <a href="halaman">Beranda</a>
            <a href="tentang">Tentang</a>
            <a href="program-studi">Program Studi</a>
            <a href="biaya">Biaya</a>
        </nav>
    </header>

    <section class="prodi-header">
        <h1>Program Studi Unggulan</h1>
        <p>Politeknik NSC Surabaya - Membentuk Profesional Muda Kompeten.</p>
    </section>

    <div class="container">
        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d3">DIPLOMA TIGA (D3)</span>
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=500&q=80" alt="Perhotelan">
            </div>
            <div class="content">
                <h3>Perhotelan</h3>
                <p>Kuasai operasional hotel standar internasional, dari Front Office hingga F&B Management.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>

        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d3">DIPLOMA TIGA (D3)</span>
                <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=500&q=80" alt="Akuntansi Bisnis">
            </div>
            <div class="content">
                <h3>Akuntansi Bisnis</h3>
                <p>Fokus pada pengelolaan keuangan perusahaan, perpajakan, dan sistem informasi akuntansi.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>

        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d3">DIPLOMA TIGA (D3)</span>
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=500&q=80" alt="Teknik Komputer">
            </div>
            <div class="content">
                <h3>Teknik Komputer</h3>
                <p>Ahli dalam hardware, jaringan komputer, cybersecurity, dan pemeliharaan sistem IT.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>

        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d3">DIPLOMA TIGA (D3)</span>
                <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=500&q=80" alt="Akuntansi">
            </div>
            <div class="content">
                <h3>Akuntansi</h3>
                <p>Menghasilkan staf akuntansi profesional dengan penguasaan software akuntansi terkini.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>

        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d4">SARJANA TERAPAN (D4)</span>
                <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=500&q=80" alt="Pengelolaan Perhotelan">
            </div>
            <div class="content">
                <h3>Pengelolaan Perhotelan</h3>
                <p>Jenjang Sarjana Terapan untuk manajerial perhotelan dengan fokus strategis bisnis.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>

        <div class="card-prodi">
            <div class="img-container">
                <span class="badge-jenjang bg-d4">SARJANA TERAPAN (D4)</span>
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=500&q=80" alt="Marketing">
            </div>
            <div class="content">
                <h3>Management Pemasaran Internasional</h3>
                <p>Strategi pemasaran global, ekspor-impor, dan analisis pasar digital mancanegara.</p>
            </div>
            <div class="footer-card">
                <span style="font-size: 0.8rem; color: #888;">Akreditasi Baik</span>
                <a href="#" class="btn-detail">DETAIL PRODI →</a>
            </div>
        </div>
    </div>

    <footer>
        <div style="font-size: 0.85rem;">
            &copy; 2026 Politeknik NSC Surabaya. All Rights Reserved.
        </div>
    </footer>

</body>
</html>