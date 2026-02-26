<?php
error_reporting(0);
if(!empty($_GET['download'] == 'doc')){
    header("Content-Type: application/vnd.ms-word");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("content-disposition: attachment;filename=".date('d-m-Y')."_laporan_rekam_medis.doc");
}
if(!empty($_GET['download'] == 'xls')){
    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("Expires: 0");
    header("content-disposition: attachment;filename=".date('d-m-Y')."_laporan_rekam_medis.xls");
}
?>

<?php
$tgla = $user->tgl_bergabung;
$tglk = $user->tgl_lahir;

$bulan = array(
'01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
'05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
'09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
);

$array1=explode("-",$tgla);
$tgl1=$array1[2].' '.$bulan[$array1[1]].' '.$array1[0];

$array2=explode("-",$tglk);
$tgl2=$array2[2].' '.$bulan[$array2[1]].' '.$array2[0];
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $title_web;?></title>

<link rel="stylesheet" href="<?= base_url();?>assets_style/assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= base_url();?>assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css">

<style>
body{
    background:#eef1f5;
    font-family:'Segoe UI', sans-serif;
}

page[size="A4"]{
    background:white;
    width:21cm;
    height:29.7cm;
    display:block;
    margin:0 auto;
    padding:2cm;
}

@media print{
    body,page[size="A4"]{
        margin:0;
        box-shadow:none;
        background:white;
    }
}

/* ===== MODERN CARD DESIGN ===== */

.member-card{
    background: linear-gradient(135deg,#1f3c88,#345da7);
    color:white;
    border-radius:20px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,0.25);
    position:relative;
    overflow:hidden;
}

.member-card:after{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:260px;
    height:260px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
}

.member-title{
    text-align:center;
    font-weight:600;
    letter-spacing:2px;
    margin-bottom:35px;
    font-size:22px;
}

.member-info table{
    width:100%;
}

.member-info td{
    padding:8px 4px;
    font-size:15px;
}

.member-info td:first-child{
    width:150px;
    opacity:0.85;
}

.member-info td:last-child{
    font-weight:600;
}

.member-photo-wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
}

.member-photo{
    width:160px;
    height:200px;
    border-radius:15px;
    border:5px solid rgba(255,255,255,0.5);
    object-fit:cover;
    box-shadow:0 15px 40px rgba(0,0,0,0.35);
}

.member-since{
    margin-top:25px;
    font-size:13px;
    opacity:0.85;
}

.print-btn{
    margin:20px;
}
@media print {
    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
</head>

<body>

<div class="container">
    <div class="pull-left print-btn">
        <strong>Preview Kartu Anggota</strong>
    </div>
    <div class="pull-right print-btn">
        <button class="btn btn-success" onclick="printDiv('printableArea')">
            <i class="fa fa-print"></i> Print File
        </button>
    </div>
</div>

<div id="printableArea">
<page size="A4">

<div class="member-card">

    <div class="member-title">
        KARTU ANGGOTA PERPUSTAKAAN
    </div>

    <div class="row">

        <div class="col-sm-7 member-info">
            <table>
                <tr>
                    <td>ID Anggota</td>
                    <td>:</td>
                    <td><?= $user->id_login;?></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><?= $user->nama;?></td>
                </tr>
                <tr>
                    <td>TTL</td>
                    <td>:</td>
                    <td><?= $user->tempat_lahir;?>, <?= $tgl2;?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td><?= $user->alamat;?></td>
                </tr>
                <tr>
                    <td>Tgl Bergabung</td>
                    <td>:</td>
                    <td><?= $tgl1;?></td>
                </tr>
            </table>

            <div class="member-since">
                Member Since <?= $tgl1;?>
            </div>
        </div>

        <div class="col-sm-5 member-photo-wrapper">
            <img src="<?= base_url();?>assets_style/image/<?= $user->foto;?>"
                 class="member-photo img-responsive">
        </div>

    </div>

</div>

</page>
</div>

<script>
function printDiv(divName){
    var printContents=document.getElementById(divName).innerHTML;
    var originalContents=document.body.innerHTML;
    document.body.innerHTML=printContents;
    window.print();
    document.body.innerHTML=originalContents;
}
</script>

</body>
</html>