<?PHP
//print_r($_POST);
include('koneksi.php');
include('fungsi.php');
if($_POST['modul']=="akses_berkala" && $_POST['aksi']=="tambah"){
	echo"SELECT *FROM eps_tablok WHERE KD LIKE '".substr($_POST['lokasi'],0,2)."%'<br />";
	echo"SELECT *FROM eps_tablokb WHERE KOLOK LIKE '".substr($_POST['lokasi'],0,2)."%'";
	$tablok=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablok WHERE KD LIKE '".substr($_POST['lokasi'],0,2)."%'"));
	if(substr($_POST['lokasi'],2,6)!="000000"){
		mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO akses_berkala VALUES ('".$_POST['kode_user']."','".$_POST['lokasi']."','".$_POST['lokasi']."','','','')");
	}else{
		$select_tablokb=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablokb WHERE KOLOK LIKE '".substr($_POST['lokasi'],0,2)."%'");
		while($tablokb=mysqli_fetch_array($select_tablokb)){
			$jmlakses_berkala=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user='".$_POST['kode_user']."' AND kd='".$tablok['KD']."' AND kolok='".$tablokb['KOLOK']."'"));
			if($jmlakses_berkala==0){
				mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO akses_berkala VALUES ('".$_POST['kode_user']."','".$tablok['KD']."','".$tablokb['KOLOK']."','','','')");
				//echo"INSERT INTO akses_berkala VALUES ('".$_POST['kode_user']."','".$tablok['KD']."','".$tablokb['KOLOK']."','','','')";
			}else{
				continue;
			}
		}
	}
	header("location:media.php?modul=modul&file=akses_modul&akses_modul=berkala&kode_user=".$_POST['kode_user']);
}elseif($_POST['aksi']=="hapus"){
	
}
?>