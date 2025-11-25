<?php
//print_r($_POST);
$kode=$_POST['kode'];
$tahun=$_POST['tahun'];
$kodeskpd=$_POST['kodeskpd'];
$nosurat=$_POST['nosurat'];
$perihal=$_POST['perihal'];
$indeks=$_POST['indeks'];
$kodekla=$_POST['kodekla'];
$lampiran=$_POST['lampiran'];

$tglditerima=$_POST['tglditerima'];
$tgl211=substr($tglditerima,0,2);
$bln211=substr($tglditerima,3,2);
$thn211=substr($tglditerima,6,4);
$tglsk211 = $thn211."-".$bln211."-".$tgl211;

$hitung1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where tahun='$tahun'"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_surat where tahun='$tahun'");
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
$tanggalsk=$_POST['tglsurat'];
$tgl21=substr($tanggalsk,0,2);
$bln21=substr($tanggalsk,3,2);
$thn21=substr($tanggalsk,6,4);
$tglsk21 = $thn21."-".$bln21."-".$tgl21;

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;
move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile);

		$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_surat values ('','$no', '$kode', '$tahun', '$kodeskpd', '$nosurat', '$tglsk21', '$perihal', '$indeks', '$tglsk211','$kodekla','$lampiran','','','','1')") ;
$a=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_disposisi order by kodedisposisi");
	while($cek=mysqli_fetch_array($a)){
	$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_disposisi_suratmasuk values ('$cek[kodedisposisi]','$no', '$tahun','')");
	}
$b=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_kasi order by kode_kasi");
	while($cek2=mysqli_fetch_array($b)){
	$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_kasi_suratmasuk values ('$cek2[kode_kasi]','$no', '$tahun','','')");
	}
		//header("location:?modul=arsip&file=inputsuratmasuk");

?>
