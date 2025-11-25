<?php
//alert("masuk");
print_r($_POST);
//echo ("Sukses ... !!!");
$kasi=$_POST['kasi'];
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_kasi values ('', '$kasi')") ;
		header("location:?modul=arsip&file=bidang");
?>
