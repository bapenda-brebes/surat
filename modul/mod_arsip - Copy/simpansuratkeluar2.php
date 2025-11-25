<?php
//alert("masuk");
//print_r($_POST);
//$noagenda=$_POST['noagenda'];
$kode=$_POST['kode'];
$tahun=$_POST['tahun'];
$kodeskpd=$_POST['kodeskpd'];
$kode_kasi=$_POST['kode_kasi'];
$nosurat=$_POST['nosurat'];
$perihal=$_POST['perihal'];
$indeks=$_POST['indeks'];
$kodekla=$_POST['kodekla'];
$lampiran=$_POST['lampiran'];
$catatan=$_POST['catatan'];

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;

$tglditerima=$_POST['tglditerima'];
$tgl211=substr($tglditerima,0,2);
$bln211=substr($tglditerima,3,2);
$thn211=substr($tglditerima,6,4);
$tglsk211 = $thn211."-".$bln211."-".$tgl211;

$tanggalsk=$_POST['tglsurat'];
$tgl21=substr($tanggalsk,0,2);
$bln21=substr($tanggalsk,3,2);
$thn21=substr($tanggalsk,6,4);
$tglsk21 = $thn21."-".$bln21."-".$tgl21;

$hitung1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_suratkeluar where tglsurat<='$tglsk21' order by no_agenda desc"));
//$nosurat=$hitung1['no_agenda'].'A'; 0001A
	if(substr($hitung1['no_agenda'],4,1)==""){
		$nosurat=$hitung1['no_agenda'].'A';
	}elseif(substr($hitung1['no_agenda'],4,1)=="A"){
		$nosurat=substr($hitung1['no_agenda'],0,4).'B';
	}elseif(substr($hitung1['no_agenda'],4,1)=="B"){
		$nosurat=substr($hitung1['no_agenda'],0,4).'C';
	}elseif(substr($hitung1['no_agenda'],4,1)=="C"){
		$nosurat=substr($hitung1['no_agenda'],0,4).'D';
	}else{
		$nosurat=substr($hitung1['no_agenda'],0,4).'E';
	}
$nosurat2=$kodekla.'/'.$nosurat.'/'.$tahun;

move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile);
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_suratkeluar values ('','$kodekla', '$indeks', '$nosurat', '$nosurat2', '$perihal', '$kodeskpd', '$kode_kasi', '$tglsk21', '$lampiran','$catatan','$alamatfile','$tahun','$kode')") ;
		echo "<script>alert(\"Data Berhasil Disimpan dengan Nomor Surat : $nosurat2\")</script>";
		echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=arsip&file=tahun6\">");
		//header("location:?modul=arsip&file=inputsuratkeluar2");
?>
