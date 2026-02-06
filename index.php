<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Rental Kendaraan</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- MDB CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet"/>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    /* Background gradient biru soft elegan */
    body {
      background: linear-gradient(135deg, #cce7ff, #99ccff);
      height: 100vh;
    }

    .card-custom {
      border-radius: 1rem;
      padding: 30px;
      background: #ffffff;
      border: 1px solid #b3d1ff;
    }

    /* Warna judul & subjudul */
    .title-text {
      font-weight: 700;
      color: #1a3d7c; /* biru tua elegan */
      letter-spacing: 0.5px;
    }

    .subtitle-text {
      color: #3366cc; /* biru medium */
      font-size: 15px;
      font-weight: 500;
    }

    /* Tombol warna biru soft */
    .btn-primary-custom {
      background-color: #4d79ff; /* biru cerah */
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 1.1rem;
      color: white;
    }

    .btn-primary-custom:hover {
      background-color: #3355cc; /* biru lebih gelap saat hover */
    }

    /* Ikon mobil warna biru soft */
    .icon-car {
      color: #4d79ff;
    }
  </style>
</head>
<body>

<section class="vh-100 d-flex justify-content-center align-items-center">
  <div class="card shadow-lg card-custom col-11 col-sm-9 col-md-7 col-lg-5">

    <div class="card-body">

      <!-- Logo -->
      <div class="text-center mb-4">
        <i class="fas fa-cash-register fa-3x mb-3 icon-car"></i>
        <h2 class="title-text mb-0">Sistem Informasi</h2>
        <h4 class="subtitle-text">Penjualan Supermarket</h4>
      </div>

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

    </div>

  </div>
</section>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>

</body>
</html>
