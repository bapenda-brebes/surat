<?php
//alert("masuk");
//print_r($_POST);
//echo ("Sukses ... !!!");
//$kode_user=$_POST['kode_user'];
$kode_kasi=$_POST['kode_kasi'];
$kasi=$_POST['kasi'];
$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi set kasi='$kasi' where kode_kasi='$kode_kasi'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
if ($input){
		header("location:?modul=arsip&file=bidang");
}
?>
