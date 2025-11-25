<?php
$kdusul=$_POST['kdusul'];
$tglsk=$_POST['tglsk'];
$tgl=substr($tglsk,0,2);
$bln=substr($tglsk,3,2);
$thn=substr($tglsk,6,4);
$tglsk2 = $thn."-".$bln."-".$tgl;

require_once 'koneksi.php';
require_once 'fungsi.php';
//require('fpdf/fpdf.php');
require_once 'fpdf/invoice.php';

$pdf = new PDF_Invoice( 'P', 'mm', 'Legal' );
			
//$input=mysql_query("update eps_generate set TGLSK='$tglsk2' where KDUSUL='$kdusul'") or die (mysql_error());
$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_berkala set TGLSK='$tglsk2' where kdusul='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
$db_query = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_berkala where kdusul='$kdusul' order by F_07 desc");
while($data=mysqli_fetch_array($db_query)) {    
	//$query2 ="SELECT * FROM eps_mastfip where B_02='$data[B_02]'";
	$data2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where B_02='$data[B_02]'"));    
	//$depan=$data2[B_03A];
	//$depan2=$data2[B_03B];
	$input3=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_mastfip set F_06='$tglsk2' where B_02='$data[B_02]'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	if($depan=$data2['B_03A']<>"-" && $depan2=$data2['B_03B']<>"-"){
		$depan3=$data2['B_03A']."."." ".$data2['B_03'].","." ".$data2['B_03B'];
	}elseif($depan=$data2['B_03A']<>"-" && $depan2=$data2['B_03B']=="-"){
		$depan3=$data2['B_03A']."."." ".$data2['B_03'];
	}elseif($depan=$data2['B_03A']=="-" && $depan2=$data2['B_03B']<>"-"){
		$depan3=$data2['B_03'].","." ".$data2['B_03B'];
	}elseif($depan=$data2['B_03A']=="-" && $depan2=$data2['B_03B']=="-"){
		$depan3=$data2['B_03'];
	}
	$data3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data[F_07]'"));    
	$data4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='$data[F_04]'"));
	$data5=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pp"));
	//TABEL PEJABAT
	if(substr($data['F_07'],0,1)=="3"){
		$data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='6'"));
		$data7=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where G_05B='$data6[NAMA]'"));
	}else{
		$data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='10'"));
		$data7=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where G_05B='$data6[NAMA]'"));
	}
//echo $data4['NAMA'];
	if($depan1=$data7['B_03A']<>"-" && $depan21=$data7['B_03B']<>"-"){
		$depan31=$data7['B_03A']."."." ".$data7['B_03'].","." ".$data7['B_03B'];
	}elseif($depan1=$data7['B_03A']<>"-" && $depan21=$data7['B_03B']=="-"){
		$depan31=$data7['B_03A']."."." ".$data7['B_03'];
	}elseif($depan1=$data7['B_03A']=="-" && $depan21=$data7['B_03B']<>"-"){
		$depan31=$data7['B_03'].","." ".$data7['B_03B'];
	}elseif($depan1=$data7['B_03A']=="-" && $depan21=$data7['B_03B']=="-"){
		$depan31=$data7['B_03'];
	}
	$data8=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data7[F_07]'"));
	//$pdf = new PDF('P','mm','Legal');
	$pdf->AddPage();
	//$pdf->temporaire( "DRAFT BERKALA" );

	$pdf->SetFont('Arial','',15);
	//$pdf->SetFillColor(255,255,255);
	//untuk warna text
	$pdf->SetTextColor(0,0,0);
	//$this->Ln();
	//$this->_newobj();
	$pdf->Image('lambang2.png',18,7,62,65);
	$pdf->Cell(10,3,'',0,0,'L');
	$pdf->MultiCell(185,3,'PEMERINTAH KABUPATEN BREBES',0,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',22); //jenis font : Times New Romans, Bold, ukuran 14
	if(substr($data['F_07'],0,1)=="3") {
		$pdf->Cell(10,3,'',0,0,'L');
		$pdf->MultiCell(185,10,'BADAN KEPEGAWAIAN DAERAH',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->SetFont('Arial','',11); //jenis font : Times New Romans, Bold, ukuran 14
		$pdf->Cell(10,3,'',0,0,'L');
		$pdf->MultiCell(185,2,'Jl. R.A. Kartini No. 3 Telp. (0283) 672586 Fax. (0283) 671724',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->Cell(10,3,'',0,0,'L');
		$pdf->MultiCell(185,8,'BREBES 52212',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->SetY(32);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(33);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(33.3);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
	} else {
		$pdf->SetFont('Arial','',26); //jenis font : Times New Romans, Bold, ukuran 14
		$pdf->Cell(10,3,'',0,0,'L');
		$pdf->MultiCell(185,12,'SEKRETARIAT DAERAH',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->SetFont('Arial','',11); //jenis font : Times New Romans, Bold, ukuran 14
		$pdf->Cell(10,3,'',0,0,'L');
		$pdf->MultiCell(185,0,'Jl. P. Diponegoro No. 141 Telp. (0283) 67031 - 671132 Fax. (0283) 672323',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->Cell(10,3,'',0,0,'L');
			$pdf->MultiCell(185,10,'BREBES 52212',0,'C'); //TBLR (untuk garis)=> B = Bottom,
		$pdf->SetY(33);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(34);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(34.3);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
	}

	//$pdf->Cell(0.1);
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(120,14,'',0,0,'L');
	$pdf->Cell(75,14,'Brebes,       '.tgl_indonesia3($data['TGLSK']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(75,14,'Brebes,       ',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'Nomor',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	if(substr($data['F_07'],0,1)=="3") {			
		$pdf->Cell(100,5,'822.3 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->Cell(100,5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(61,5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'Lampiran',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'-',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'Yth.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'BUPATI BREBES',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'Perihal',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'Kenaikan Gaji Berkala',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'di',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'An. Sdr.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',11);
	$pdf->Cell(56,5,'BREBES',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',11);
	$pdf->Cell(91,5,$depan3,0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',11);			
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(161,5,''." "." "." "." "." "." "." "." "." "." "." "." ".'Dengan ini diberitahukan dengan hormat, berhubung dengan telah dipenuhinya masa kerja golongan dan syarat-syarat lainnya kepada :',0); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,2,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'1.',10); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'N a m a',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,5,$depan3,0,1); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(61,5,'',1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'2.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'NIP',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,5,$data['B_02'],0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'3.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Tempat / Tanggal Lahir',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,5,ucwords(strtolower($data2['B_04'])).","." ".tgl_indonesia($data2['B_05']),0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'4.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Pangkat',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	if($data['B_08']=="2") {
		$pdf->Cell(86,5,ucwords(strtolower($data3['PANJANG']))." "."-"." ".$data3['NAMA'],0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->Cell(86,5,'CPNS'." "."-"." ".$data3['NAMA'],0,1); //TBLR (untuk garis)=> B = Bottom,
	}
			
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'5.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Jabatan',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	if (substr($data['G_05B'],7,3)=="UPT") {
	$pdf->MultiCell(86,5,str_replace("Upt","UPT",ucwords(strtolower($data['G_05B']))),0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif (substr($data['G_05B'],0,4)=="PLKB") {
	$pdf->MultiCell(86,5,str_replace("Plkb","PLKB",ucwords(strtolower($data['G_05B']))),0,1); //TBLR (untuk garis)=> B = Bottom,
	//$lurah=substr($data['G_05B'],0,5)=="LURAH"
	} elseif (substr($data['G_05B'],0,5)=="LURAH") {
	$pdf->MultiCell(86,5,str_replace("Kelurahan","",ucwords(strtolower($data['G_05B']))),0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif (substr($data['G_05B'],0,10)=="SEKRETARIS") {
	$pdf->MultiCell(86,5,str_replace("Kelurahan Kelurahan","Kelurahan",ucwords(strtolower($data['G_05B']))),0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->MultiCell(86,5,str_replace("Dan","dan",ucwords(strtolower($data['G_05B']))),0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'6.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Kantor / Tempat',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	
	//Unit Kerja Kecamatan
	if (substr($data['NM'],0,9)=="KECAMATAN") {
		$pdf->MultiCell(86,5,ucwords(strtolower($data['NM'])),0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		if (substr($data['NM'],0,6)=="BAGIAN"){
			$pdf->MultiCell(86,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
		} else {
		if (substr($data['NM'],0,2)=="TK") {
			$pdf->MultiCell(86,5,str_replace("Tk","TK",ucwords(strtolower($data['NM']))),0,1);
		} else {
		if (substr($data['NM'],12,4)=="DPRD"){
				$pdf->MultiCell(86,5,str_replace("Dprd","DPRD",ucwords(strtolower($data['NM']))),0); //TBLR (untuk garis)=> B = Bottom,
		} else {
		if (substr($data['NM'],0,4)=="UPTD") {
			$pdf->MultiCell(86,5,str_replace("Uptd","UPTD",ucwords(strtolower($data['NM']))),0,1);
		} else {
		if (substr($data['NM'],0,4)=="SMPN") {
			$pdf->MultiCell(86,5,str_replace("Smpn","SMPN",ucwords(strtolower($data['NM']))),0,1);
		} else {
		if (substr($data['NM'],0,4)=="SMAN") {
			$pdf->MultiCell(86,5,str_replace("Sman","SMAN",ucwords(strtolower($data['NM']))),0,1);
		} else {
		if (substr($data['NM'],0,4)=="SMKN") {
			$pdf->MultiCell(86,5,str_replace("Smkn","SMKN",ucwords(strtolower($data['NM']))),0,1);
		} else {
		if (substr($data['NM'],0,15)=="BADAN NARKOTIKA") {
			$pdf->MultiCell(86,5,'Pelaksana Harian Badan Narkotika Kabupaten',0,1);
		} else {
			$pdf->MultiCell(86,5,str_replace("Dan","dan",ucwords(strtolower($data['NM']))),0,1); //TBLR (untuk garis)=> B = Bottom,
		}
	}
	}
	}
	}
	}
	}
	}
	}
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'7.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Gaji Pokok',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	
	if($data['B_08']=="1") {
		$hasilgaji=0.8*$data['F_03'];	
		$pdf->Cell(86,5,'80% X '.rupiah($data['F_03'])." "."="." ".rupiah($hasilgaji),0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->Cell(86,5,rupiah($data['F_03']),0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(155,5,'( Atas Dasar Surat Keputusan tentang Gaji / Pangkat yang ditetapkan )',0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'a. Oleh Pejabat',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	if ($data4['NAMA']=="SEKRETARIS DAERAH") {
		$pdf->MultiCell(86,5,ucwords(strtolower($data4['NAMA']))." ".'Kabupaten Brebes',0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif ($data4['NAMA']=="KEPALA BADAN KEPEGAWAIAN DAERAH") {
		$pdf->MultiCell(86,5,'Kepala BKD Kabupaten Brebes',0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->MultiCell(86,5,ucwords(strtolower($data4['NAMA'])),0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'b. Tanggal',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,tgl_indonesia($data['F_06']),0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'c. Nomor',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,$data['F_05'],0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'d. Tgl mulai berlakunya gaji tsb.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,tgl_indonesia($data['F_01']),0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'e. Masa Kerja Gol pada tgl tersebut',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,$data['F_02']." ".'Tahun'." ".$data['F_02A']." ".'Bulan',0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',12);			
	$pdf->Cell(161,10,'DIBERIKAN KENAIKAN GAJI BERKALA HINGGA MEMPEROLEH',0,1); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->SetFont('Arial','',11);			
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'8.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',11);			
	$pdf->Cell(65,5,'Gaji Pokok',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	if($data['B_08']=="1") {
		$hasilgaji2=0.8*$data['GAPOK'];	
		$pdf->Cell(86,5,'80% X '.rupiah($data['GAPOK'])." "."="." ".rupiah($hasilgaji2),0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->Cell(86,5,rupiah($data['GAPOK']),0,1); //TBLR (untuk garis)=> B = Bottom,
	}

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,5,'9.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Berdasarkan Masa Kerja',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,$data['MSTHN']." ".'Tahun'." ".$data['MSBLN']." ".'Bulan',0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(2,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8,5,'10.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Dalam Golongan / Ruang',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	if($data['B_08']=="2") {
		$pdf->MultiCell(86,5,$data3['NAMA'],0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->MultiCell(86,5,'CPNS'." "."-"." ".$data3['NAMA'],0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(2,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8,5,'11.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,5,'Mulai Tanggal',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(86,5,tgl_indonesia($data['TMTSK']),0,1); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(161,5,''." "." "." "." "." "." "." "." "." "." "." "." ".'Diharapkan agar sesuai dengan Pasal 1 Peraturan Pemerintah Nomor'." ".$data5['pp']." ".'kepada Pegawai tersebut dapat dibayarkan penghasilan berdasarkan gaji yang baru.',0); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(91,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(56,5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,strtoupper($data7['G_05B']),0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'KABUPATEN BREBES',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,$depan31,0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,ucwords(strtolower($data8['PANJANG'])),0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'NIP. '.$data7['B_02'],0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

if(substr($data['F_07'],0,1)=="4") {
		if($data['NM']=="DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN" || $data['NM']=="INSPEKTORAT" || substr($data['G_05B'],0,9)=="STAF AHLI" || substr($data['G_05B'],0,7)=="ASISTEN" || substr($data['G_05B'],0,17)=="SEKRETARIS DAERAH"){
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'TEMBUSAN :',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'5. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'6. Kepala BKD Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 		
		} else {
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'TEMBUSAN :',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'5. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'6. Kepala BKD Kabupaten Brebes ;',0,1,'L'); 
			if (substr($data['NM'],0,9)=="KECAMATAN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. '.ucwords(strtolower(substr($data['NM'],2,5)))." ".ucwords(strtolower(substr($data['NM'],10,20)))." ".';',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'8. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'9. Pertinggal.','B','L'); 
			} elseif (substr($data['NM'],0,6)=="BAGIAN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				//$pdf->MultiCell(190,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
				$pdf->Cell(190,5,'7. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'8. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'9. Pertinggal.','B','L'); 
			} elseif (substr($data['NM'],0,2)=="TK") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				//$pdf->MultiCell(190,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
				$pdf->Cell(190,5,'7. Kepala Dinas Pendidikan Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'8. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'9. Pertinggal.','B','L'); 
			} elseif ($data['NM']=="BADAN KEPEGAWAIAN DAERAH") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} elseif ($data['NM']=="BADAN NARKOTIKA KABUPATEN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Kepala Pelaksana Harian Badan Narkotika Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'8. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'9. Pertinggal.','B','L'); 
			} else {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'8. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'9. Pertinggal.','B','L'); 
			}
		}
} else {
		if($data['NM']=="DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN" || $data['NM']=="INSPEKTORAT" || substr($data['G_05B'],0,9)=="STAF AHLI" || substr($data['G_05B'],0,7)=="ASISTEN" || substr($data['G_05B'],0,17)=="SEKRETARIS DAERAH"){
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'TEMBUSAN :',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'4. Inspektur Kabupaten Brebes ;',0,1,'L');
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'5. Kepala DPPK Kabupaten Brebes ;',0,1,'L');
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'6. Kepala BKD Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
		} else {
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'TEMBUSAN :',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); 
			$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(190,5,'5. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); 
			if (substr($data['NM'],0,9)=="KECAMATAN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'6. '.ucwords(strtolower(substr($data['NM'],2,5)))." ".ucwords(strtolower(substr($data['NM'],10,20)))." ".';',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} elseif (substr($data['NM'],0,6)=="BAGIAN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				//$pdf->MultiCell(190,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
				$pdf->Cell(190,5,'6. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} elseif (substr($data['NM'],0,2)=="TK") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				//$pdf->MultiCell(190,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
				$pdf->Cell(190,5,'6. Kepala Dinas Pendidikan Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} elseif (substr($data['NM'],12,4)=="DPRD") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				//$pdf->MultiCell(190,5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Setda Brebes',0); //TBLR (untuk garis)=> B = Bottom,		
				$pdf->Cell(190,5,'6. Sekretaris DPRD Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} elseif ($data['NM']=="BADAN KEPEGAWAIAN DAERAH") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'6. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'7. Pertinggal.','B','L'); 
			} elseif ($data['NM']=="BADAN NARKOTIKA KABUPATEN") {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'6. Kepala Pelaksana Harian Badan Narkotika Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			} else {
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'6. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Kabupaten Brebes ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(190,5,'7. Pegawai yang bersangkutan ;',0,1,'L'); 
				$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
				$pdf->Cell(120,5,'8. Pertinggal.','B','L'); 
			}
		}
	}
}
	//Page footer
	//}
	//}
    //menampilkan output berupa halaman PDF
    //$pdf = new PDF('P','cm','A4');
//$pdf = new PDF();
//$pdf->SetTitle($title);
//$pdf->AliasNbPages();
//$pdf->AddPage();
//$pdf->Content();
$pdf->Output();
?>



<!--$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Content();
$pdf->Output();-->