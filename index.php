<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Penjualan Supermarket</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- MDB CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet"/>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    /* Body & background gradient */
    body {
      background: linear-gradient(135deg, #cce7ff, #99ccff);
      height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Card utama */
    .card-custom {
      border-radius: 1rem;
      padding: 35px 30px;
      background: #ffffff;
      border: 1px solid #b3d1ff;
      box-shadow: 0 10px 30px rgba(58,95,160,0.1);
    }

    /* Judul & subjudul */
    .title-text {
      font-weight: 700;
      color: #1a3d7c;
      letter-spacing: 0.5px;
      font-size: 2rem;
    }

    .subtitle-text {
      color: #3366cc;
      font-size: 1rem;
      font-weight: 500;
    }

    /* Tombol login */
    .btn-primary-custom {
      background-color: #4d79ff;
      border: none;
      padding: 12px;
      border-radius: 10px;
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
      background-color: #3355cc;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Ikon */
    .icon-car {
      color: #4d79ff;
    }

    /* Info demo akun */
    .demo-info {
      margin-top:15px;
      background: rgba(77,121,255,0.15);
      padding:12px;
      border-radius:12px;
      color:#1a3d7c;
      font-size:14px;
      text-align:center;
      font-weight:500;
    }

    .form-label {
      font-weight: 500;
      color: #2f4f7f;
    }

    .form-control:focus {
      border-color: #4d79ff;
      box-shadow: 0 0 5px rgba(77,121,255,0.2);
      outline: none;
    }
  </style>
</head>
<body>

<section class="vh-100 d-flex justify-content-center align-items-center">
  <div class="card shadow-lg card-custom col-11 col-sm-9 col-md-7 col-lg-5">

    <div class="card-body">

      <!-- Logo & judul -->
      <div class="text-center mb-4">
        <i class="fas fa-cash-register fa-3x mb-3 icon-car"></i>
        <h2 class="title-text mb-0">Sistem Informasi</h2>
        <h5 class="subtitle-text">Penjualan Supermarket</h5>
      </div>

      <!-- Form login -->
      <form action="login.php" method="post">

        <!-- Username -->
        <div class="form-outline mb-4">
          <input type="text" id="username" name="username" class="form-control form-control-lg" required />
          <label class="form-label" for="username">Username</label>
        </div>

        <!-- Password -->
        <div class="form-outline mb-4">
          <input type="password" id="password" name="password" class="form-control form-control-lg" required />
          <label class="form-label" for="password">Password</label>
        </div>

        <!-- Tombol Login -->
        <button class="btn btn-primary-custom w-100 mb-3" type="submit">
          Login
        </button>
      </form>

      <!-- Demo akun -->
      <div class="demo-info">
        <b>Akun Demo :</b><br>
        Admin : <b>bilqiis</b> | Password : <b>admin1</b><br>
        Kasir : <b>velonia</b> | Password : <b>kasir1</b>
      </div>

    </div>

  </div>
</section>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>

</body>
</html>
