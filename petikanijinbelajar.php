<?php
$kdusul=$_POST['kdusul'];
$tglsk=$_POST['tglsk'];
$tgl=substr($tglsk,0,2);
$bln=substr($tglsk,3,2);
$thn=substr($tglsk,6,4);
$tglsk2 = $thn."-".$bln."-".$tgl;
$nomorbaru=$_POST['nomorbaru'];

require_once 'koneksi.php';
require_once 'fungsi.php';
//require('fpdf/fpdf.php');
require_once 'fpdf/invoice.php';

$pdf = new PDF_Invoice( 'P', 'mm', 'Legal' );
			
//$input=mysql_query("update eps_generate set TGLSK='$tglsk2' where KDUSUL='$kdusul'") or die (mysql_error());
$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_ijinbelajar set tglsk='$tglsk2',nomorbaru='$nomorbaru' where kdusul2='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
$db_query = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_ijinbelajar where kdusul2='$kdusul' order by nourut");
while($data=mysqli_fetch_array($db_query)) {    
$no=$no+1;
	//$query2 ="SELECT * FROM eps_ijinbelajar where B_02='$data[B_02]'";
	$data2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_ijinbelajar where kdusul2='$kdusul' and b_02='$data[b_02]'"));    
	//$depan=$data2[b_03a];
	//$depan2=$data2[b_03b];
	//$input3=mysql_query("update eps_ijinbelajar set F_06='$tglsk2' where B_02='$data[B_02]'") or die (mysql_error());
	if($depan=$data2['b_03a']<>"-" && $depan2=$data2['b_03b']<>"-"){
		$depan3=$data2['b_03a']."."." ".$data2['b_03'].","." ".$data2['b_03b'];
	}elseif($depan=$data2['b_03a']<>"-" && $depan2=$data2['b_03b']=="-"){
		$depan3=$data2['b_03a']."."." ".$data2['b_03'];
	}elseif($depan=$data2['b_03a']=="-" && $depan2=$data2['b_03b']<>"-"){
		$depan3=$data2['b_03'].","." ".$data2['b_03b'];
	}elseif($depan=$data2['b_03a']=="-" && $depan2=$data2['b_03b']=="-"){
		$depan3=$data2['b_03'];
	}
	$data3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data[e_04]'"));    
	$data4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok where KD='$data[instansi]'"));
	$data5=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tbfakultas where kd_fakultas='$data[kd_fakultas]'"));
	//TABEL PEJABAT
		$data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='".$data['dari']."'"));
		$data7=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tbsekolah where kd_sekolah='$data[kd_sekolah]'"));
		//$data6=mysql_fetch_array(mysql_query("SELECT * FROM eps_tabpjb where KODE='10'"));
		//$data7=mysql_fetch_array(mysql_query("SELECT * FROM eps_ijinbelajar where G_05B='$data6[NAMA]'"));
//echo $data4['NAMA'];
	$data8=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data7[e_04]'"));
	$data9=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabdik where KOD='$data2[kod]'"));
	$data10=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tbfakultas where kd_sekolah='$data[kd_sekolah]' and fakultas='$data[kd_fakultas]'"));
	$data11=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabdik where KOD='$data10[jenjang]'"));
	$data12=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabdik_all where KOD='$data2[kd_fakultas]' and TKT='$data2[kod]'"));
	$sd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablokb where KOLOK='$data2[unor]'"));
		$sd2=substr($data2['unor'],0,2).'000000';
		$sd3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok where KD='$sd2'"));
	$sd4=substr($sd3['NM'],16,50);
	
	//$pdf = new PDF('P','mm','Legal');
	$pdf->AddPage();
	//$pdf->temporaire( "DRAFT BERKALA" );
	//$pdf->temporaire( "DRAFT IJIN BELAJAR" );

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

	//$pdf->Cell(0.1);
	$pdf->SetFont('Arial','',13);
	//$pdf->Cell(195,14,'',0,1,'C');
	$pdf->Cell(195,20,'PETIKAN',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',11);
	$pdf->Cell(195,0,'SURAT IZIN BELAJAR',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(75,14,'Brebes,       ',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(195,10,' Nomor : '.$data['nomorbaru'],0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'												Berdasarkan Surat '.str_replace("Rsud","RSUD",ucwords(strtolower($data['dari']))).' Kabupaten Brebes Nomor '.$data['nosurat'].' Tanggal '.tgl_indonesia($data['tglsurat']).', diberikan Izin Belajar kepada :',0); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'No. Urut',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,6,$no,0,1); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(61,5,'',1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Nama',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,6,$depan3,0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'NIP',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,6,$data['b_02'],0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Pangkat / Golongan Ruang',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,6,ucwords(strtoupper($data3['PANJANG'])).' - '.ucwords(strtoupper($data3['NAMA'])),0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Pendidikan',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(86,6,$data['pendidikan'],0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Jabatan',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	if (substr($data['g_05b'],0,4)=="GURU") {
	$pdf->MultiCell(106,6,$data['g_05b'].' '.$sd['NALOK'].' '.$sd4,0,1); //TBLR (untuk garis)=> B = Bottom,
	}else{
	$pdf->MultiCell(106,6,$data['g_05b'],0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Unit Organisasi',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	if (substr($data['g_05b'],0,7)=="Guru SM") {//Guru SM Kepala SM
		$pdf->MultiCell(106,6,'Dinas Pendidikan Kabupaten Brebes',0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif (substr($data['g_05b'],0,9)=="Kepala SM") {
		$pdf->MultiCell(106,6,'Dinas Pendidikan Kabupaten Brebes',0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif(substr($data4['NM'],0,4)=="UPTD"){
		$pdf->MultiCell(106,6,'DINAS PENDIDIKAN KABUPATEN BREBES',0,1); //TBLR (untuk garis)=> B = Bottom,
	} elseif(substr($data4['NM'],0,9)=="KELURAHAN"){
		$pdf->MultiCell(106,6,'KECAMATAN BREBES KABUPATEN BREBES',0,1); //TBLR (untuk garis)=> B = Bottom,
	} else {
		$pdf->MultiCell(106,6,$data4['NM'].' KABUPATEN BREBES',0,1); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'Untuk melanjutkan pada jenjang pendidikan '.$data11['KET']. ' program studi '.str_replace("Dan","dan",ucwords(strtolower($data12['KET']))).' pada '.$data7['nm_sekolah'].', Tahun Akademik '.$data['tahunakademik'].'.',0); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(175,6,'dengan ketentuan :',0,1); 
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'1.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(169,6,'Kegiatan pendidikan tersebut dilaksanakan di luar jam kerja dan tidak mengganggu kelancaran pelaksanaan tugas kedinasan ;',0);
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'2.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(169,6,'Biaya pendidikan ditanggung sepenuhnya oleh Pegawai Negeri Sipil yang bersangkutan ;',0);
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'3.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(169,6,'Tidak akan menuntut kenaikan pangkat penyesuaian ijazah ;',0);
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'4.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(169,6,'Setelah menyelesaikan pendidikan tetap bekerja pada Pemerintah Kabupaten Brebes ;',0);
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'5.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(169,6,'Izin Belajar ini dinyatakan tidak berlaku apabila :',0);
	$pdf->Cell(21,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8,6,'5.1.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(161,6,'Proses belajar mengajar yang ditempuh oleh yang bersangkutan ternyata melanggar ketentuan standar dan norma akademik berdasarkan peraturan perundang-undangan yang berlaku ;',0);
	$pdf->Cell(21,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8,6,'5.2.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(161,6,'Dikemudian hari terbukti perolehan ijazah melanggar ketentuan peraturan perundang-undangan yang berlaku.',0);
	
	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'												Demikian Surat Izin Belajar ini diberikan kepada Pegawai Negeri Sipil yang bersangkutan untuk dipergunakan sebagaimana mestinya.',0); //TBLR (untuk garis)=> B = Bottom,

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
	$pdf->Cell(100,5,'Brebes, '.tgl_indonesia($data['tglsk']),0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,6,'BUPATI BREBES',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(5,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(61,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(75,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(100,5,'TTD',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(120,5,'Petikan sesuai dengan aslinya :',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(120,6,'KEPALA BADAN KEPEGAWAIAN DAERAH',0,0,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(40,6,'Hj. IDZA PRIYANTI, SE',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(120,5,'KABUPATEN BREBES,',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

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
	$pdf->Cell(120,5,'Dra. LUTFIYATUL LATIFAH',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(120,6,'Pembina Utama Muda',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(120,6,'NIP. 19580104 198603 2 002',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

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