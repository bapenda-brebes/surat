<?php

/* file simpan.php */
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost",  "root",  "11111"));
mysqli_select_db($GLOBALS["___mysqli_ston"], simpeg);
//print_r($_POST);

mysqli_query($GLOBALS["___mysqli_ston"], "insert into eps_tabpjb set KODE='', NAMA='" . $_POST['nama'] . "'");
	echo "<script>alert('Nama Jabatan Baru Berhasil Disimpan')</script>";
	//echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=berkala&file=alamat\">");
?>   
