<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title_web; ?></title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?= base_url('assets_style/assets/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css'); ?>">

    <!-- Custom Login CSS -->
    <link rel="stylesheet" href="<?= base_url('assets_style/assets/dist/css/login-modern.css'); ?>">
</head>

<body class="login-modern">

<div class="login-wrapper">

    <div class="login-card">
<?php if($this->session->flashdata('error')): ?>
    <div class="login-error">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

        <div class="login-header">
    <img src="<?= base_url('assets_style/image/book.png'); ?>" 
         alt="Logo Perpustakaan" 
         class="logo-img"
          style="width:110px; height:auto;">>

    <h1>Perpustakaan</h1>
    <p>Sistem Informasi Digital</p>
</div>

        <form action="<?= base_url('login/auth'); ?>" method="POST">

            <div class="input-group-modern">
                <i class="fa fa-user"></i>
                <input type="text" name="user" required autocomplete="off">
                <label>Username</label>
            </div>

            <div class="input-group-modern">
                <i class="fa fa-lock"></i>
                <input type="password" name="pass" required autocomplete="off">
                <label>Password</label>
            </div>

            <button type="submit" class="btn-modern">
                <i class="fa fa-sign-in"></i> Sign In
            </button>

        </form>

        <div class="login-footer">
            © <?= date("Y"); ?> Sistem Informasi Perpustakaan
        </div>

    </div>

</div>

<script src="<?= base_url('assets_style/assets/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<script src="<?= base_url('assets_style/assets/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>

</body>
</html>