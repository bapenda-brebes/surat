<?php
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_disposisi_suratmasuk set disposisi='1' where tahun='2016' and no_agenda='0200' and kodedisposisi='1'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		/*echo "<script>alert(\"Data Berhasil Disimpan\")</script>";*/
		header("location:?modul=arsip&file=editsuratmasuk");
?>