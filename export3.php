<?php 
function xlsBOF() {
echo pack("ssssss", 0x809, 0x8, 0x0, 0x10, 0x0, 0x0);
return;
}
 
function xlsEOF() {
echo pack("ss", 0x0A, 0x00);
return;
}
 
function xlsWriteNumber($Row, $Col, $Value) {
echo pack("sssss", 0x203, 14, $Row, $Col, 0x0);
echo pack("d", $Value);
return;
}
 
function xlsWriteLabel($Row, $Col, $Value ) {
$L = strlen($Value);
echo pack("ssssss", 0x204, 8 + $L, $Row, $Col, 0x0, $L);
echo $Value;
return;
}
	$output1 = array(
    //"sEcho"                => intval($input['sEcho']),
    //"iTotalRecords"        => $iTotal,
    //"iTotalDisplayRecords" => $iFilteredTotal,
    "aaData1"               => array(),
	);
 
//koneksi ke database dan jalankan query
require_once 'koneksi.php';
$kode_user=$_POST['kode_user'];
//$akses=mysql_query("select * from akses_berkala where kode_user='$kode_user' and akses3='Y'");
	$queryaksesberkala=$db->query("SELECT *FROM akses_berkala where kode_user='$kode_user' and akses3='Y'");
	$aksesskpd="(";
	while ( $aRow1 = $queryaksesberkala->fetch_assoc() ) {
		$aa1=substr($aRow1['kolok'],0,2) ;//2015-09-09
		$aa2=substr($aRow1['kolok'],2,2) ;//2015-09-09
		$aa3=substr($aRow1['kolok'],4,2) ;//2015-09-09
		$aa4=substr($aRow1['kolok'],6,2) ;//2015-09-09
		$aksesskpd.= "(A_01=$aa1 AND A_02=$aa2 AND A_03=$aa3 AND A_04=$aa4) OR ";
		$output1['aaData1'][] = $row1;
	}
	$aksesskpd.=")";
	
	$aksesskpd=str_replace(" OR )",")",$aksesskpd);

	$result = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT eps_mastfip.B_02, eps_mastfip.B_03A, eps_mastfip.B_03, eps_mastfip.B_03B, eps_tgolru.NAMA, eps_mastfip.E_05, eps_mastfip.G_05B FROM eps_mastfip INNER JOIN eps_tgolru ON eps_mastfip.F_07 = eps_tgolru.KODE where ".$aksesskpd." and eps_mastfip.B_08<>'3'");
	!$result?die(mysqli_error($GLOBALS["___mysqli_ston"])):'';	
//pengaturan nama file
$namaFile = "hasilekspor.xls";
//pengaturan judul data
$judul = "DAFTAR CPNS/PNS";
//baris berapa header tabel di tulis
$tablehead = 2;
//baris berapa data mulai di tulis
$tablebody = 3;
//no urut data
$nourut = 1;
 
//penulisan header
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
header("Content-Type: application/force-download");
header("Content-Type: application/octet-stream");
header("Content-Type: application/download");
header("Content-Disposition: attachment;filename=".$namaFile."");
header("Content-Transfer-Encoding: binary ");
 
 
xlsBOF();
 
xlsWriteLabel(0,0,$judul);  
 
$kolomhead = 0;
xlsWriteLabel($tablehead,$kolomhead++,"NO URUT");              
xlsWriteLabel($tablehead,$kolomhead++,"NIP");             
xlsWriteLabel($tablehead,$kolomhead++,"GELAR DEPAN");             
xlsWriteLabel($tablehead,$kolomhead++,"NAMA");             
xlsWriteLabel($tablehead,$kolomhead++,"GELAR BELAKANG");             
xlsWriteLabel($tablehead,$kolomhead++,"GOLONGAN");
xlsWriteLabel($tablehead,$kolomhead++,"TMT GOL");
xlsWriteLabel($tablehead,$kolomhead++,"JABATAN");
 
while ($data = mysqli_fetch_array($result))
{
$kolombody = 0;
 
//gunakan xlsWriteNumber untuk penulisan nomor dan xlsWriteLabel untuk penulisan string
xlsWriteNumber($tablebody,$kolombody++,$nourut);
xlsWriteLabel($tablebody,$kolombody++,$data['B_02']);
xlsWriteLabel($tablebody,$kolombody++,$data['B_03A']);
xlsWriteLabel($tablebody,$kolombody++,$data['B_03']);
xlsWriteLabel($tablebody,$kolombody++,$data['B_03B']);
xlsWriteLabel($tablebody,$kolombody++,$data['NAMA']);
xlsWriteLabel($tablebody,$kolombody++,$data['E_05']);
xlsWriteLabel($tablebody,$kolombody++,$data['G_05B']);
 
$tablebody++;
$nourut++;
}
 
xlsEOF();
exit();
?>