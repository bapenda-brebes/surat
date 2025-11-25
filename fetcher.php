<?PHP
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
include('koneksi.php');
include('fungsi.php');
?>
<script language="javascript" src="js/ajax.js"></script>
<?php 
if($_GET['cmd']=="akses_berkala_cek_all"){
	if($_GET['value']==1){
		$value='Y';
	}else{
		$value='';
	}
	mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE akses_berkala SET ".$_GET['name']."='".$value."' WHERE kode_user='".$_GET['kode_user']."'");
}elseif($_GET['cmd']=="akses_berkala"){
	$select_akses_berkala=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user='".$_GET['kode_user']."' AND kd='".$_GET['kd']."' AND kolok='".$_GET['kolok']."'");
	$jml_akses_berkala=mysqli_num_rows($select_akses_berkala);
	if($jml_akses_berkala==1){
		mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE akses_berkala SET ".$_GET['name']."='".$value."' WHERE kode_user='".$_GET['kode_user']."' AND kd='".$_GET['kd']."' AND kolok='".$_GET['kolok']."'");
	}
}
//echo"Masuk Fetcher";
?>
