<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>404 | Halaman Tidak Ditemukan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#020617,#0F172A,#1E293B);
overflow:hidden;
color:white;
}

/* floating books */

.book{
position:absolute;
font-size:30px;
opacity:0.25;
animation:float 8s infinite ease-in-out;
}

.book:nth-child(1){top:10%; left:15%;}
.book:nth-child(2){top:80%; left:20%; animation-delay:2s;}
.book:nth-child(3){top:20%; right:15%; animation-delay:4s;}
.book:nth-child(4){bottom:15%; right:20%; animation-delay:1s;}

@keyframes float{
0%{transform:translateY(0px);}
50%{transform:translateY(-25px);}
100%{transform:translateY(0px);}
}

/* container */

.container{
position:relative;
z-index:2;
text-align:center;
padding:70px 80px;
border-radius:18px;
background:rgba(255,255,255,0.05);
backdrop-filter:blur(16px);
box-shadow:0 25px 60px rgba(0,0,0,0.45);
max-width:560px;
animation:fadeIn 1s ease;
}

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* icon */

.icon{
font-size:75px;
margin-bottom:10px;
animation:floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon{
0%{transform:translateY(0px);}
50%{transform:translateY(-8px);}
100%{transform:translateY(0px);}
}

/* 404 */

.code{
font-size:100px;
font-weight:600;
letter-spacing:6px;
background:linear-gradient(90deg,#38bdf8,#60a5fa);
-webkit-background-clip:text;
background-clip: text;
-webkit-text-fill-color:transparent;
}

/* line */

.line{
width:90px;
height:4px;
background:#38bdf8;
margin:25px auto;
border-radius:4px;
}

/* title */

.title{
font-size:26px;
font-weight:500;
margin-bottom:10px;
}

/* message */

.message{
font-size:15px;
color:#cbd5f5;
line-height:1.8;
margin-top:5px;
}

/* quote */

.quote{
margin-top:20px;
font-size:14px;
font-style:italic;
color:#94a3b8;
}

/* footer */

.footer{
margin-top:25px;
font-size:12px;
color:#64748b;
letter-spacing:1px;
}

</style>
</head>

<body>

<!-- floating books background -->

<div class="book">📚</div>
<div class="book">📖</div>
<div class="book">📘</div>
<div class="book">📗</div>

<div class="container">

<div class="icon">📖</div>

<div class="code">404</div>

<div class="line"></div>

<div class="title">
<?php echo $heading; ?>
</div>

<div class="message">
<?php echo $message; ?>
</div>

<div class="quote">
“Setiap perpustakaan menyimpan cerita yang terlihat,
dan cerita yang tersembunyi.
Mungkin halaman ini bukan hilang…
hanya belum waktunya untuk ditemukan.”
</div>

<div class="footer">
Sistem Informasi Perpustakaan Digital
</div>

</div>

</body>
</html>