
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LAHANREHAT | Beranda</title>

  <link rel="stylesheet" href="./assets/css/adminlte.css">

  <style>
    body {
      margin: 0;
      min-height: 100vh;
      font-family: Arial, sans-serif;
      background: linear-gradient(
        rgba(47, 107, 79, 0.65),
        rgba(47, 107, 79, 0.65)
      ), linear-gradient(135deg, #A9C5A0, #F1EBD7);
    }

    .header {
      background: #2F6B4F;
      padding: 18px 5%;
      color: white;
      font-size: 18px;
      font-weight: bold;
    }

    .beranda {
      min-height: calc(100vh - 58px);
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 30px 15px;
    }

    .konten {
      color: white;
      max-width: 850px;
    }

    .selamat {
      display: inline-block;
      background: #A9C5A0;
      padding: 8px 18px;
      font-size: 13px;
      margin-bottom: 15px;
    }

    .konten h1 {
      font-size: 48px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .konten p {
      font-size: 17px;
      margin-bottom: 30px;
    }

    .tombol {
      display: inline-block;
      padding: 12px 30px;
      margin: 5px;
      text-decoration: none;
      border-radius: 4px;
      font-weight: bold;
    }

    .login {
      background: #2F6B4F;
      color: white;
    }

    .daftar {
      border: 1px solid white;
      color: white;
    }

    .login:hover {
      background: #24553E;
      color: white;
    }

    .daftar:hover {
      background: #F1EBD7;
      color: #2F6B4F;
    }

    @media (max-width: 576px) {
      .konten h1 {
        font-size: 34px;
      }

      .konten p {
        font-size: 14px;
      }
    }
  </style>
</head>

<body>

  <div class="header">
    Sistem Pendataan & Penyewaan Lahan Kosong Desa | LAHANREHAT
  </div>

  <div class="beranda">
    <div class="konten">

      <div class="selamat">
        SELAMAT DATANG
      </div>

      <h1>LAHANREHAT</h1>

      <p>
        Cari dan sewa lahan kosong dengan proses yang mudah,
        praktis, dan transparan.
      </p>

      <a href="login.php" class="tombol login">
        Login
      </a>

      <a href="register.php" class="tombol daftar">
        Daftar
      </a>

    </div>
  </div>

</body>
</html>
