<script type="text/javascript">
function konfirmasi() {
$pilihan=confirm("Yakin Data Ini Mau Dihapus");
if($pilihan){
		return true
	}else{
		return false
	}
}

function simpan() {
$pilihan=confirm("Anda Yakin Data Ini Sudah Benar");
if($pilihan){
		return true
	}else{
		return false
	}
}

</script>
<?php
if(!$_SESSION['kode_user']){
	$kode_user=$_GET['kode_user'];
}else{
	$kode_user=$_SESSION['kode_user'];
}
?>
<?php 
//print_r($_POST);
$aa=$_POST['kdlokasi'];
$ab=$_POST['username'];
$ac=$_POST['password'];
$ad=$_POST['nama'];
$ae=$_POST['level'];
?>
<?php
$lokasi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablokb WHERE KOLOK='$aa'"));
?>
<?php
if($lokasi['NALOK']=="KECAMATAN") {
	$lokasi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok WHERE KD='$aa'"));
	$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into users values ('','$aa','$ab',md5('$ac'),'$ad','User','$lokasi2[NM]','','','','','','','')") ;
	echo "<script>alert(\"Data Berhasil Disimpan\")</script>";
	echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=user&file=users\">");
} else {
	$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into users values ('','$aa','$ab',md5('$ac'),'$ad','User','$lokasi[NALOK]','','','','','','','')") ;
	echo "<script>alert(\"Data Berhasil Disimpan\")</script>";
	echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=user&file=users\">");
}
?>
