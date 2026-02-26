<?php defined('BASEPATH') OR exit('No direct script access allowed');?> 
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php echo $title_web;?> | Sistem Informasi Perpustakaan</title>
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

<link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/dist/css/AdminLTE.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/dist/css/skins/_all-skins.min.css">

<!-- CUSTOM MODERN CSS -->
<link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/dist/css/dashboard-modern.css">

<script src="<?php echo base_url();?>assets_style/assets/bower_components/jquery/dist/jquery.min.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="hold-transition skin-blue-light sidebar-mini">
<div class="wrapper">

<header class="main-header">

<a href="<?php echo base_url('index.php/dashboard');?>" class="logo modern-logo-wrap">
    <span class="logo-mini">PS</span>
    <span class="logo-lg">
        <span class="logo-dot"></span>
        Perpustakaan
    </span>
</a>

<nav class="navbar navbar-static-top">
<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"></a>

<div class="navbar-custom-menu">
<ul class="nav navbar-nav">
<li>
<?php $d = $this->db->query("SELECT * FROM tbl_login WHERE id_login = '$idbo'")->row(); ?>
<a href="<?= base_url('user/edit/'.$idbo);?>">
<i class="fa fa-user-circle"></i> 
<?php echo $d->nama; ?> 
<span class="badge-role"><?php echo $d->level; ?></span>
</a>
</li>
<li>
<a href="<?php echo base_url();?>login/logout">
<i class="fa fa-sign-out"></i> Logout
</a>
</li>
</ul>
</div>
</nav>
</header>