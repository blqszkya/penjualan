<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan Supermarket</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <style>
        /* =====================
           GLOBAL
        ====================== */
        body{
            background:#d0ebff;
            font-family:'Segoe UI', Tahoma, sans-serif;
        }

        /* =====================
           NAVBAR
        ====================== */
        .navbar-inverse{
            background:linear-gradient(135deg,#a0c4ff,#cdb4ff);
            border:none;
            border-radius:0;
            box-shadow:0 6px 20px rgba(0,0,0,.12);
        }

        /* Brand */
        .navbar-inverse .navbar-brand{
            color:#102a56 !important;
            font-weight:700;
            letter-spacing:1px;
            transition:.3s;
        }
        .navbar-inverse .navbar-brand:hover{
            transform:scale(1.07);
            color:#061b3a !important;
        }

        /* Menu */
        .navbar-inverse .navbar-nav > li > a{
            color:#102a56 !important;
            font-weight:600;
            padding:15px 18px;
            position:relative;
            transition:.3s;
        }

        /* Underline animasi */
        .navbar-inverse .navbar-nav > li > a::after{
            content:'';
            position:absolute;
            left:50%;
            bottom:6px;
            width:0;
            height:3px;
            background:#fff;
            border-radius:10px;
            transition:.3s;
        }

        /* Hover + Active underline */
        .navbar-inverse .navbar-nav > li:hover > a::after,
        .navbar-inverse .navbar-nav > .active > a::after{
            width:60%;
            left:20%;
        }

        /* Hover */
        .navbar-inverse .navbar-nav > li > a:hover{
            background:rgba(77,121,255,.25);
            color:#fff !important;
            transform:translateY(-2px);
        }

        /* Active (INI YANG NGIKUTIN KLIK) */
        .navbar-inverse .navbar-nav > .active > a,
        .navbar-inverse .navbar-nav > .active > a:hover,
        .navbar-inverse .navbar-nav > .active > a:focus{
            background:#4d79ff !important;
            color:#fff !important;
            border-radius:8px;
        }

        /* Halo user */
        .navbar-inverse .navbar-text{
            color:#102a56 !important;
            font-weight:600;
            margin-top:15px;
        }

        /* Navbar animation */
        .navbar{
            animation:drop .6s ease;
        }
        @keyframes drop{
            from{opacity:0;transform:translateY(-20px);}
            to{opacity:1;transform:translateY(0);}
        }
    </style>
</head>

<body>

<?php
session_start();
if ($_SESSION['status']!="login") {
    header("location:../index.php?pesan=belum_login");
}

/* === AUTO ACTIVE MENU === */
$page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <i class="glyphicon glyphicon-shopping-cart"></i> Supermarket
            </a>
        </div>

        <div class="collapse navbar-collapse">

            <ul class="nav navbar-nav">
                <li class="<?= ($page=='index.php')?'active':'' ?>">
                    <a href="index.php"><i class="glyphicon glyphicon-home"></i> Home</a>
                </li>

                <li class="<?= ($page=='barang.php')?'active':'' ?>">
                    <a href="barang.php"><i class="glyphicon glyphicon-modal-window"></i> Barang</a>
                </li>

                <li class="<?= ($page=='user.php')?'active':'' ?>">
                    <a href="user.php"><i class="glyphicon glyphicon-user"></i> User</a>
                </li>

                <li class="<?= ($page=='laporan.php')?'active':'' ?>">
                    <a href="laporan.php"><i class="glyphicon glyphicon-list-alt"></i> Laporan</a>
                </li>

                <li class="<?= ($page=='penjualan.php')?'active':'' ?>">
                    <a href="penjualan.php"><i class="glyphicon glyphicon-shopping-cart"></i> Penjualan</a>
                </li>

                <li>
                    <a href="logout.php"><i class="glyphicon glyphicon-log-out"></i> Logout</a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?= $_SESSION['username']; ?></b> 👋
                    </p>
                </li>
            </ul>

        </div>
    </div>
</nav>
