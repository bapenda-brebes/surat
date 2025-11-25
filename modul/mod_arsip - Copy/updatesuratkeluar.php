<?php
//alert("masuk");
//print_r($_POST);
//$noagenda=$_POST['noagenda'];
$id=$_POST['id'];
	$cari_no_agenda=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_suratkeluar where id='$id'"));
$kode=$_POST['kode'];
$kodekla=$_POST['kodekla'];
$tahun=$_POST['tahun'];
$lampiran=$_POST['lampiran'];
$noagenda=$_POST['noagenda'];
$nocampuran=$kodekla.'/'.$noagenda.'/'.$tahun;
$kode_kasi=$_POST['kode_kasi'];
$kodeskpd=$_POST['kodeskpd'];
$nosurat=$_POST['nosurat'];
$indeks=$_POST['indeks'];
$perihal=$_POST['perihal'];
$catatan=$_POST['catatan'];

$tanggalsk=$_POST['tglsurat'];
$tgl21=substr($tanggalsk,0,2);
$bln21=substr($tanggalsk,3,2);
$thn21=substr($tanggalsk,6,4);
$tglsk21 = $thn21."-".$bln21."-".$tgl21;

$tanggalsk1=$_POST['tglditeruskan'];
$tgl211=substr($tanggalsk1,0,2);
$bln211=substr($tanggalsk1,3,2);
$thn211=substr($tanggalsk1,6,4);
$tglsk211 = $thn211."-".$bln211."-".$tgl211;

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;

	if (move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile)) {
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_suratkeluar set gambar_user='$alamatfile' where id='$id'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		if ("?modul=arsip&file=daftarsuratkeluar&tahun=$tahun"){
	}
	}
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_suratkeluar set kodeskpd='".$_POST['kodeskpd']."', kodekla='".$_POST['kodekla']."', indeks='".$_POST['indeks']."', nosurat='$nocampuran', tglsurat='$tglsk21', lampiran='".$_POST['lampiran']."', perihal='".$_POST['perihal']."',  kode_kasi='".$_POST['kode_kasi']."',   catatan='".$_POST['catatan']."' where id='$id'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		/*echo "<script>alert(\"Data Berhasil Disimpan\")</script>";*/
		//header("location:?modul=arsip&file=daftarsuratkeluar&tahun=$tahun");
		echo "<script>alert(\"Nomor Agenda : $cari_no_agenda[nosurat] Berhasil Diupdate\")</script>";
		echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=arsip&file=daftarsuratkeluar&tahun=$tahun\">");
?>
