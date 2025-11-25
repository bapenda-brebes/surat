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
//$aa=$_POST[kdlokasi];
$ab=$_POST['username'];
$ac=$_POST['password'];
$ad=$_POST['nama'];
//$ae=$_POST[level];
?>
<?php
//$cek_data2=mysql_fetch_array(mysql_query("SELECT * FROM tb_alamat WHERE kdlokasi='$aa'"));
?>
<?php
$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into userbkd values ('','$ab',md5('$ac'),'$ad','Admin')") ;
	echo "<script>alert(\"Data Berhasil Disimpan\")</script>";
	echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=user&file=admin\">");
?>
