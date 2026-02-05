<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Biaya | Politeknik NSC Surabaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nsc-blue: #002e5d;
            --nsc-blue-light: #004080;
            --nsc-gold: #f39c12;
            --white: #ffffff;
            --gray-bg: #f4f7f6;
            --nsc-dark: #001a33;
        }

        /* Base & Nav Styles */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--gray-bg); line-height: 1.6; }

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

        /* Content Styles (Sesuai kode asli Anda) */
        .container-biaya {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .header-biaya {
            text-align: center;
            margin-bottom: 50px;
        }

        .header-biaya h2 {
            font-family: 'Montserrat', sans-serif;
            color: var(--nsc-blue);
            font-size: 2.2rem;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .header-biaya .underline {
            width: 80px;
            height: 4px;
            background: var(--nsc-gold);
            margin: 0 auto;
            border-radius: 2px;
        }

        .card-table {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
        }

        thead {
            background: var(--nsc-blue);
            color: var(--white);
        }

        th {
            font-family: 'Montserrat', sans-serif;
            padding: 20px;
            text-align: left;
            font-size: 1rem;
            letter-spacing: 1px;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: #444;
            font-size: 0.95rem;
        }

        tbody tr:hover {
            background-color: #f9fbff;
            transition: 0.3s;
        }

        .komponen-name {
            font-weight: 600;
            color: var(--nsc-blue);
        }

        .price-val {
            font-weight: 700;
            color: #2c3e50;
        }

        .badge-promo {
            background: #27ae60;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: 10px;
            display: inline-block;
            vertical-align: middle;
        }

        .note-container {
            margin-top: 30px;
            background: #fff9e6;
            border-left: 5px solid var(--nsc-gold);
            padding: 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #7d6608;
        }

        .cta-container {
            text-align: center;
            margin-top: 40px;
        }

        .btn-daftar {
            background: var(--nsc-gold);
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            transition: 0.4s;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.3);
        }

        /* Footer */
        footer {
            background: var(--nsc-dark);
            color: #bdc3c7;
            padding: 40px 8% 20px;
            margin-top: 80px;
        }
        
        @media screen and (max-width: 768px) {
            nav { display: none; }
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            tr { border: 1px solid #eee; margin-bottom: 15px; }
            td { border: none; border-bottom: 1px solid #eee; position: relative; padding-left: 50%; text-align: right; }
            td:before {
                content: attr(data-label);
                position: absolute; left: 15px; width: 45%; padding-right: 10px;
                white-space: nowrap; text-align: left; font-weight: 700; color: var(--nsc-blue);
            }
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

    <div class="container-biaya">
        <div class="header-biaya">
            <h2>Estimasi Biaya Kuliah</h2>
            <div class="underline"></div>
            <p style="color: #666; margin-top: 15px;">Transparansi biaya pendidikan untuk masa depan cemerlang.</p>
        </div>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>KOMPONEN BIAYA</th>
                        <th>DIPLOMA 3 (D3)</th>
                        <th>SARJANA TERAPAN (D4)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="KOMPONEN BIAYA" class="komponen-name">Pendaftaran & Tes Potensi</td>
                        <td data-label="D3" class="price-val">Rp 250.000</td>
                        <td data-label="D4" class="price-val">Rp 300.000</td>
                    </tr>
                    <tr>
                        <td data-label="KOMPONEN BIAYA" class="komponen-name">
                            Uang Gedung (DPP)
                            <span class="badge-promo">DISKON GEL. 1</span>
                        </td>
                        <td data-label="D3" class="price-val">Rp 4.500.000</td>
                        <td data-label="D4" class="price-val">Rp 5.500.000</td>
                    </tr>
                    <tr>
                        <td data-label="KOMPONEN BIAYA" class="komponen-name">SPP / Bulan</td>
                        <td data-label="D3" class="price-val">Rp 800.000</td>
                        <td data-label="D4" class="price-val">Rp 950.000</td>
                    </tr>
                    <tr>
                        <td data-label="KOMPONEN BIAYA" class="komponen-name">Jas Almamater & Orientasi</td>
                        <td data-label="D3" class="price-val">Rp 1.250.000</td>
                        <td data-label="D4" class="price-val">Rp 1.250.000</td>
                    </tr>
                    <tr>
                        <td data-label="KOMPONEN BIAYA" class="komponen-name">Biaya Lab & Praktikum</td>
                        <td data-label="D3" style="color: #27ae60; font-weight: 600;">FREE</td>
                        <td data-label="D4" style="color: #27ae60; font-weight: 600;">FREE</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="note-container">
            <strong>⚠️ Catatan Penting:</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                <li>Biaya SPP sudah termasuk ujian (UTS/UAS).</li>
                <li>Dapatkan potongan tambahan bagi pendaftar melalui jalur prestasi.</li>
                <li>Biaya di atas adalah estimasi Gelombang 1.</li>
            </ul>
        </div>

        <div class="cta-container">
            <a href="https://wa.me/6281232353344" class="btn-daftar">AMBIL PROMO PENDAFTARAN SEKARANG</a>
        </div>
    </div>

    <footer>
        <div style="text-align: center; font-size: 0.8rem;">
            &copy; 2026 Politeknik NSC Surabaya. All Rights Reserved.
        </div>
    </footer>

</body>
</html>