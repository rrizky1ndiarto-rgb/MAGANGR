<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Diri - Raffi</title>
    <style>
        /* Menggunakan font modern */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Container Kartu */
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Bagian Atas (Header Biru) */
        .card-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 120px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            font-weight: 600;
            color: #2a5298;
            border: 5px solid rgba(255,255,255,0.2);
            position: absolute;
            top: 80px;
        }

        /* Isi Konten */
        .card-body {
            padding: 60px 30px 40px;
            text-align: center;
        }

        .card-body h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 5px;
        }

        .status {
            font-size: 14px;
            color: #2a5298;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 25px;
            display: block;
        }

        .info-list {
            text-align: left;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            font-weight: 600;
        }

        .info-value {
            font-size: 15px;
            color: #444;
            display: block;
            line-height: 1.4;
        }

        /* Button Action */
        .btn-contact {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 25px;
            background: #2a5298;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-contact:hover {
            background: #1e3c72;
            box-shadow: 0 5px 15px rgba(42, 82, 152, 0.3);
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="card-header"></div>
        <div class="profile-icon">R</div>
        
        <div class="card-body">
            <h1>Raffi</h1>
            <span class="status">Personal Information</span>

            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">Jl. Merdeka No. 123, Surabaya</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Telepon</span>
                    <span class="info-value">0812-3456-7890</span>
                </div>
            </div>

            <a href="https://wa.me/6281234567890" class="btn-contact">Hubungi Saya</a>
        </div>
    </div>

</body>
</html>