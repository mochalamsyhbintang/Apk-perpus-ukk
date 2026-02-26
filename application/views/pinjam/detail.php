<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<style>
.modern-detail-card{
    background:#ffffff;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    overflow:hidden;
    margin-bottom:20px;
}

.modern-detail-header{
    background:linear-gradient(90deg,#0f2027,#203a43,#2c5364);
    color:white;
    padding:18px 25px;
    font-size:18px;
    font-weight:600;
}

.modern-detail-body{
    padding:25px;
}

.modern-table td{
    padding:10px 6px;
    border:none !important;
}

.modern-sub-box{
    background:#f8fafc;
    border-radius:10px;
    padding:12px;
    margin-top:8px;
}

.badge-modern{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.badge-success{background:#16a34a;color:white;}
.badge-danger{background:#dc2626;color:white;}
.badge-warning{background:#facc15;color:#333;}
</style>

<div class="content-wrapper">
<section class="content-header">
<h1><i class="fa fa-book text-primary"></i> <?= $title_web;?></h1>
</section>

<section class="content">

<div class="modern-detail-card">
<div class="modern-detail-header">
Detail Pinjam Buku
</div>

<div class="modern-detail-body">
<div class="row">

<!-- LEFT SIDE -->
<div class="col-md-5">

<table class="table modern-table">
<tr>
<td width="150">No Peminjaman</td>
<td>:</td>
<td><?= $pinjam->pinjam_id;?></td>
</tr>

<tr>
<td>Tgl Peminjaman</td>
<td>:</td>
<td><?= $pinjam->tgl_pinjam;?></td>
</tr>

<tr>
<td>Tgl Pengembalian</td>
<td>:</td>
<td><?= $pinjam->tgl_balik;?></td>
</tr>

<tr>
<td>ID Anggota</td>
<td>:</td>
<td><?= $pinjam->anggota_id;?></td>
</tr>

<tr>
<td>Lama Peminjaman</td>
<td>:</td>
<td><?= $pinjam->lama_pinjam;?> Hari</td>
</tr>

<tr>
<td>Biodata</td>
<td>:</td>
<td>

<?php
$user = $this->M_Admin->get_tableid_edit('tbl_login','anggota_id',$pinjam->anggota_id);
if($user && $user->nama != null){
echo '<div class="modern-sub-box">
Nama : '.$user->nama.'<br>
Telepon : '.$user->telepon.'<br>
Email : '.$user->email.'<br>
Alamat : '.$user->alamat.'<br>
Level : '.$user->level.'
</div>';
}else{
echo 'Anggota Tidak Ditemukan';
}
?>

</td>
</tr>

</table>
</div>

<!-- RIGHT SIDE -->
<div class="col-md-7">

<table class="table modern-table">

<tr>
<td width="130">Status</td>
<td>:</td>
<td>
<?php
if($pinjam->status == 'Di Kembalikan'){
echo '<span class="badge-modern badge-success">'.$pinjam->status.'</span>';
}else{
echo '<span class="badge-modern badge-warning">'.$pinjam->status.'</span>';
}
?>
</td>
</tr>

<tr>
<td>Tgl Kembali</td>
<td>:</td>
<td>
<?php 
if($pinjam->tgl_kembali == '0'){
echo '<span class="badge-modern badge-danger">Belum Dikembalikan</span>';
}else{
echo $pinjam->tgl_kembali;
}
?>
</td>
</tr>

<tr>
<td>Denda</td>
<td>:</td>
<td>
<?php 
$pinjam_id = $pinjam->pinjam_id;
$denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
$total_denda = $denda->row();

if($pinjam->status == 'Di Kembalikan' && $total_denda){
echo $this->M_Admin->rp($total_denda->denda);
}else{
$jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();            
$date1 = date('Ymd');
$date2 = preg_replace('/[^0-9]/','',$pinjam->tgl_balik);
$diff = $date1 - $date2;

if($diff > 0 ){
$dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif'); 
echo '<span class="text-danger">'.$this->M_Admin->rp($jml*($dd->harga_denda*$diff)).'</span>';
}else{
echo '<span class="text-success">Tidak Ada Denda</span>';
}
}
?>
</td>
</tr>

<tr>
<td>Kode Buku</td>
<td>:</td>
<td>
<?php
$pin = $this->M_Admin->get_tableid('tbl_pinjam','pinjam_id',$pinjam->pinjam_id);
$no =1;
foreach($pin as $isi){
$buku = $this->M_Admin->get_tableid_edit('tbl_buku','buku_id',$isi['buku_id']);
echo $no.'. '.$buku->buku_id.'<br>';
$no++;
}
?>
</td>
</tr>

<tr>
<td>Data Buku</td>
<td>:</td>
<td>
<div class="modern-sub-box">
<table class="table modern-table">
<thead>
<tr>
<th>No</th>
<th>Title</th>
<th>Penerbit</th>
<th>Tahun</th>
</tr>
</thead>
<tbody>
<?php 
$no=1;
foreach($pin as $isi){
$buku = $this->M_Admin->get_tableid_edit('tbl_buku','buku_id',$isi['buku_id']);
?>
<tr>
<td><?= $no;?></td>
<td><?= $buku->title;?></td>
<td><?= $buku->penerbit;?></td>
<td><?= $buku->thn_buku;?></td>
</tr>
<?php $no++;}?>
</tbody>
</table>
</div>
</td>
</tr>

</table>

</div>

</div>

<div class="text-right">
<a href="<?= base_url('transaksi');?>" class="btn btn-danger">Kembali</a>
</div>

</div>
</div>

</section>
</div>