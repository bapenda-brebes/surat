<?php
$kdusul=$_POST['kdusul'];
$nomorbaru2=$_POST['nomorbaru2'];
$tglsk=$_POST['tglsk2'];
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
$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_ijingelar set tglsk2='$tglsk2', nomorbaru2='$nomorbaru2' where kdusul='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
$db_query = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_ijingelar where kdusul='$kdusul' order by nourut");
while($data=mysqli_fetch_array($db_query)) { 
$no=$no+1;   
	$data10=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_ijinbelajar set kdusul3='$kdusul' where b_02='$data[b_02]' and kdusul3=''") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	//$query2 ="SELECT * FROM eps_ijingelar where B_02='$data[B_02]'";
	$data2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_ijingelar where kdusul='$kdusul' and b_02='$data[b_02]'"));    
	//$depan=$data2[b_03a];
	//$depan2=$data2[b_03b];
	//$input3=mysql_query("update eps_ijingelar set F_06='$tglsk2' where B_02='$data[B_02]'") or die (mysql_error());
	if($depan=$data2['b_03a']<>"-" && $depan2=$data2['b_03b']<>"-"){
		$depan3=$data2['b_03a']."."." ".$data2['b_03'].","." ".$data2['b_03b'];
	}elseif($depan=$data2['b_03a']<>"-" && $depan2=$data2['b_03b']=="-"){
		$depan3=$data2['b_03a']."."." ".$data2['b_03'];
	}elseif($depan=$data2['b_03a']=="-" && $depan2=$data2['b_03b']<>"-"){
		$depan3=$data2['b_03'].","." ".$data2['b_03b'];
	}elseif($depan=$data2['b_03a']=="-" && $depan2=$data2['b_03b']=="-"){
		$depan3=$data2['b_03'];
	}
	$data5=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tbfakultas where fakultas='$data[kd_fakultas]' and jenjang='$data[kod]'"));
	//TABEL PEJABAT
		$data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='".$data['dari']."'"));
		$data7=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tbsekolah where kd_sekolah='$data[kd_sekolah]'"));
		$data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where B_02='$data[b_02]'"));
		$data3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data2[e_04]'"));    
		$data4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok where KD LIKE'$data6[A_01]%'"));
		//$data7=mysql_fetch_array(mysql_query("SELECT * FROM eps_ijingelar where G_05B='$data6[NAMA]'"));
//echo $data4['NAMA'];
	$data8=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabdik where KOD='$data[kod]'"));
	$data9=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabdik_all where TKT='$data2[kod]' and KOD='$data2[kd_fakultas]'"));
	$sd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablokb where KOLOK='$data2[unor]'"));
		$sd2=substr($data2['unor'],0,2).'000000';
		$sd3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok where KD='$sd2'"));
	$sd4=substr($sd3['NM'],16,50);
	//$pdf = new PDF('P','mm','Legal');
	$pdf->AddPage();
	//$pdf->temporaire( "DRAFT IJIN GELAR" );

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
	$pdf->SetFont('Arial','',14);
	//$pdf->Cell(195,14,'',0,1,'C');
	$pdf->Cell(195,20,'PETIKAN',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',12);
	$pdf->Cell(195,0,'SURAT KETERANGAN PENGGUNAAN GELAR',0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(75,14,'Brebes,       ',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',12);
	$pdf->Cell(195,10,' Nomor : '.$data['nomorbaru2'],0,1,'C'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'												Berdasarkan Surat Izin Belajar Nomor '.$data['nosurat'].' Tanggal ' .tgl_indonesia($data['tglsurat']).', dengan ini menerangkan bahwa :',0); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'No Urut',0); //TBLR (untuk garis)=> B = Bottom,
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
	$pdf->Cell(86,6,ucwords(strtoupper($data3['PANJANG']))." - ".ucwords(strtoupper($data3['NAMA'])),0,1); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Jabatan',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	if (substr($data2['g_05b'],0,4)=="GURU") {
	$pdf->MultiCell(106,6,$data2['g_05b'].' '.$sd['NALOK'].' '.$sd4,0,1); //TBLR (untuk garis)=> B = Bottom,
	}else{
	$pdf->MultiCell(106,6,$data2['g_05b'],0,1); //TBLR (untuk garis)=> B = Bottom,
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
	$pdf->MultiCell(175,6,'Telah menyelesaikan pendidikan pada :',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Universitas',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(106,6,$data7['nm_sekolah'],0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Jenjang Pendidikan',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(106,6,$data8['KET'],0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Program Studi',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(106,6,ucwords(strtolower($data9['KET'])),0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Gelar Akademik',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(106,6,$data5['gelar'],0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(65,6,'Nomor / Tanggal Ijazah',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(4,6,':',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(106,6,$data['noijazah'].' / '.tgl_indonesia($data['tglijazah']),0,1); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(176,6,'Oleh karena itu yang bersangkutan dapat menggunakan ijazah dan gelar akademik apabila :',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'1.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(170,6,'Sesuai / tidak bertentangan dengan ketentuan yang berlaku dalam administrasi kepegawaian.',0);
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(6,6,'2.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(170,6,'Penggunaan gelar akademik dalam administrasi kepegawaian dimaksud apabila telah menduduki pangkat yang sesuai dengan pendidikannya.',0);

	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'												Surat keterangan ini dinyatakan tidak berlaku apabila ternyata di kemudian hari terbukti bahwa dalam proses belajar atau ijazahnya diperoleh melalui cara-cara yang tidak sesuai dengan kaidah / norma akademik.',0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(195,6,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(175,6,'												Demikian surat keterangan penggunaan gelar ini diberikan kepada Pegawai Negeri Sipil yang bersangkutan untuk dipergunakan sebagaimana mestinya.',0); //TBLR (untuk garis)=> B = Bottom,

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
	$pdf->Cell(100,5,'Brebes, '.tgl_indonesia($data['tglsk2']),0,1,'C'); //TBLR (untuk garis)=> B = Bottom,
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