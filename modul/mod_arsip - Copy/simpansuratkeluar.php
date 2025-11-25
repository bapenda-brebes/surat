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

$hitung1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun2 where tahun='$tahun'"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_suratkeluar where tahun='$tahun'");
$jumlah_record=mysqli_num_rows($hitung);
	if($hitung1['mulaino']==''){
			$no=($jumlah_record)+1;
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}

	} else {
			$no=($jumlah_record)+$hitung1['mulaino'];
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}
	}
$nosurat=$kodekla.'/'.$no.'/'.$tahun;
$tanggalsk=$_POST['tglsurat'];
$tgl21=substr($tanggalsk,0,2);
$bln21=substr($tanggalsk,3,2);
$thn21=substr($tanggalsk,6,4);
$tglsk21 = $thn21."-".$bln21."-".$tgl21;
move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile);
		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_suratkeluar values ('','$kodekla', '$indeks', '$no', '$nosurat', '$perihal', '$kodeskpd', '$kode_kasi', '$tglsk21', '$lampiran','$catatan','$alamatfile','$tahun','$kode')") ;
		echo "<script>alert(\"Data Berhasil Disimpan dengan Nomor Surat : $nosurat\")</script>";
		echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=arsip&file=inputsuratkeluar\">");
		//header("location:cetakdisposisi.php");
		//header("location:?modul=arsip&file=inputsuratkeluar");
?>
