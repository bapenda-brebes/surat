<?
if(!$_SESSION['kode_user']){
	$kode_user=$_GET[kode_user];
}else{
	$kode_user=$_SESSION['kode_user'];
	//$array_lokasi=mysql_query("SELECT * from eps_usulkgb where kdlokasi='$kdlokasi'");
}
?>
<?php 
//print_r($_POST);
//$id=$_GET[id];
$nama=$_POST[nama];
?>
<?
//$cek_data2=mysql_fetch_array(mysql_query("SELECT * FROM tb_kabag WHERE tahun='$aa'"));
?>
<?
$sql_simpan=mysql_query("insert into eps_tabpjb values ('','$nama')") ;
//$cek_data2=mysql_fetch_array(mysql_query("SELECT * FROM eps_usulkgb WHERE kode_user='$af'"));
echo "<script>alert(\"Data Berhasil Disimpan\")</script>";
echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=berkala&file=alamat\">");
?>
