<?php
	//Connection Database
require_once'koneksi.php';
	  $cari=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM tb_file where nourut='".$_GET['nourut']."'"));
	  $delete='file_scan/'.$cari['nip'].'/'.$cari['namafile'].'.'.$cari['bentuk'];
	  unlink($delete);
	  $hapus = mysqli_query($con,  "delete from tb_file WHERE nourut='".$_GET['nourut']."'");
?>
