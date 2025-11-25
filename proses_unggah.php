<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
include('koneksi.php');
include('fungsi.php');
echo"Array POST : "; print_r($_POST);
echo"<br>Array FILES : "; print_r($_FILES); ?>
<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="css/ladda-themeless.min.css" rel="stylesheet" media="screen">
<link href="css/animate.min.css" rel="stylesheet" media="screen">
<link href="css/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
<link href="css/switchery.min.css" rel="stylesheet" media="screen">
<link href="css/font-awesome.min.css" rel="stylesheet" />

<link href="css/londinium-theme.css" rel="stylesheet" type="text/css">
<link href="css/styles.css" rel="stylesheet" type="text/css">
<link href="css/icons.css" rel="stylesheet" type="text/css">
<link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&amp;subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
<link href="css/sweet-alert.css" rel="stylesheet" media="screen">
<link href="css/ie9.css" rel="stylesheet" media="screen">
<link href="css/toastr.min.css" rel="stylesheet" media="screen">

<script type="text/javascript" src="js/ajax.js"></script>
<?PHP
$tanggal_skg=date("Y-m-d");
$waktu_skg=date("h:i:s");
$tanggal_waktu=date("Y-m-d h:i:s");
$array_tipe_file = array("png"=>"image/png", "jpg"=>"image/jpeg", "jpe"=>"image/jpeg", "jpeg"=>"image/jpeg", "gif"=>"image/gif", "bmp"=>"image/bmp");
if($_POST['modul']=="kirim_pesan" && $_POST['pengirim'] && $_POST['penerima']){
	$pesan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_pesan ORDER BY kdpesan DESC"));
	$kode_pesan=$pesan['kdpesan']+1;
	$file_name = $_FILES["file_pesan"]["name"];
	$file_type = $_FILES["file_pesan"]["type"];
	$file_size = $_FILES["file_pesan"]["size"];
	echo"Proses image 1<br />";
	if($file_name){
	echo"Proses image 2<br />";
	   if(in_array($file_type, $array_tipe_file)){
	echo"Proses image 3<br />";
		   if($_FILES["file_pesan"]["error"]==0){
	echo"Proses image 4<br />";
			   $cari_file=array_search($file_type, $array_tipe_file);
			   $imagepesan=$kode_pesan.".".$cari_file;
			   $target = "images/pesan/".$imagepesan;
			   $file_tmp=$_FILES["file_pesan"]["tmp_name"];
			   move_uploaded_file($file_tmp, $target);
		   }
	   }
	}
	$select_kirim_pesan="INSERT INTO eps_pesan VALUES ('','".$_POST['pengirim']."','".$_POST['penerima']."','".$tanggal_waktu."','".$tanggal_skg."','".$waktu_skg."','".$_POST['pesan']."','".$imagepesan."','')";
	mysqli_query($GLOBALS["___mysqli_ston"], $select_kirim_pesan); echo $select_kirim_pesan;?>
	<script>
	//alert("Masuk proses 1")
	objekKirimPesan(parent, '<?=$_POST['pengirim']?>', '<?=$_POST['penerima']?>');
	</script>
    <?PHP
}
?>