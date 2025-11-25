<?php
//print_r($_POST);

$asli=$_POST['asli'];
$nip=$_POST['nip'];
$asli2=$_POST['asli2'];
$nip2=$_POST['nip2'];
$tahun=$_POST['tahun'];
$noagenda=$_POST['noagenda'];
$jumlah=count($asli);
$jumlah2=count($nip);
/*penting*/
for($a=0;$a<$jumlah;$a++){
for($a=0;$a<$jumlah2;$a++){
//for($a=0;$a<$jumlah3;$a++){
//$q=mysql_query("insert into aksesskpd values ('$kode_user','$kolok[$a]','$kolok')") ;		
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_disposisi_suratmasuk set disposisi='$asli[$a]' where tahun='$tahun' and no_agenda='$noagenda' and kodedisposisi='$nip[$a]'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	//$input2=mysql_query("update eps_mastfip set F_05='$nomorsk[$a]' where B_02='$nip[$a]'") or die (mysql_error());
}
}

$jumlah3=count($asli2);
$jumlah4=count($nip2);
/*penting*/
for($aa=0;$aa<$jumlah3;$aa++){
for($aa=0;$aa<$jumlah4;$aa++){
//for($a=0;$a<$jumlah3;$a++){
//$q=mysql_query("insert into aksesskpd values ('$kode_user','$kolok[$a]','$kolok')") ;		
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi_suratmasuk set kasi='$asli2[$aa]' where tahun='$tahun' and no_agenda='$noagenda' and kode_kasi='$nip2[$aa]'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	//$input2=mysql_query("update eps_mastfip set F_05='$nomorsk[$a]' where B_02='$nip[$a]'") or die (mysql_error());
}
}

$id=$_POST['id'];
	$cari_no_agenda=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_surat where id='$id'"));
$kode=$_POST['kode'];
$kodekla=$_POST['kodekla'];
$tahun=$_POST['tahun'];
$noagenda=$_POST['noagenda'];

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;
$disposisi2=$_POST['disposisi2'];

$isidisposisi=$_POST['isidisposisi'];
$isidisposisi2=$_POST['isidisposisi2'];
$isidisposisi3=$_POST['isidisposisi3'];
$isidisposisi4=$_POST['isidisposisi4'];

	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi_suratmasuk set disposisi='$isidisposisi' where tahun='$tahun' and no_agenda='$noagenda' and kode_kasi='1'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi_suratmasuk set disposisi='$isidisposisi2' where tahun='$tahun' and no_agenda='$noagenda' and kode_kasi='2'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi_suratmasuk set disposisi='$isidisposisi3' where tahun='$tahun' and no_agenda='$noagenda' and kode_kasi='3'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_kasi_suratmasuk set disposisi='$isidisposisi4' where tahun='$tahun' and no_agenda='$noagenda' and kode_kasi='4'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));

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

	if (move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile)) {
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_surat set gambar_user='$alamatfile' where id='$id'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		if ("?modul=arsip&file=daftarsuratmasuk&tahun=$tahun"){
	}
	}
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_surat set kodeskpd='".$_POST['kodeskpd']."', nosurat='".$_POST['nosurat']."', tglsurat='$tglsk21', perihal='".$_POST['perihal']."', indeks='".$_POST['indeks']."', kodekla='".$_POST['kodekla']."',  tglditeruskan='$tglsk211', disposisi2='".$_POST['disposisi2']."' where id='$id'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	//header("location:?modul=arsip&file=daftarsuratmasuk&tahun=$tahun");
		echo "<script>alert(\"Nomor Agenda : $cari_no_agenda[no_agenda] Berhasil Diupdate\")</script>";
		//echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=arsip&file=daftarsuratmasuk&tahun=$tahun\">");
	    header("location:?modul=arsip&file=daftarsuratmasuk&tahun=$tahun");
?>
