<?
if(!$_SESSION['kode_user']){
	$kode_user=$_GET[kode_user];
}else{
	$kode_user=$_SESSION['kode_user'];
	//$array_lokasi=mysql_query("SELECT * from eps_usulkgb where kode_user='$kode_user'");
}
?>
<?php 
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost",  "root",  "11111"));
mysqli_select_db($GLOBALS["___mysqli_ston"], simpeg);
?>
<?

	$input=mysql_query("update users set alamat='" . $_POST['alamat'] . "', kdpos='" . $_POST['kdpos'] . "', nama_ttd='" . $_POST['namattd'] . "', nip='" . $_POST['nip'] . "', pangkat='" . $_POST['pangkat'] . "', kode='" . $_POST['jabatan'] . "', an='" . $_POST['an'] . "' where kode_user='" . $_POST['kode_user'] . "'") or die (mysql_error());
	echo "<script>alert(\"Data Berhasil Diupdate\")</script>";
	//echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=berkala&file=alamat\">");
?>
