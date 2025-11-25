<?php
$kdusul=$_POST[kdusul];
$tglsk=$_POST[tglsk];
$tgl=substr($tglsk,0,2);
$bln=substr($tglsk,3,2);
$thn=substr($tglsk,6,4);
$tglsk2 = $thn."-".$bln."-".$tgl;

require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'fpdf/fpdf.php';
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_generate set TGLSK='$tglsk2' where KDUSUL='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_berkala set TGLSK='$tglsk2' where kdusul='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));

	//$cari_kdusul=mysql_fetch_array(mysql_query("SELECT *FROM eps_usulkgb WHERE kdusul='$kdusul'"));
	//$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
	//$query_users=mysql_query($select_users);
	//$array_users=mysql_fetch_array($query_users);
	//$array_users['alamat'];
     
    //$query ="SELECT * FROM eps_berkala";
    $db_query = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_berkala where kdusul='$kdusul' order by F_07 desc");
	//$cari=$db_query[B_03];
    //Variabel untuk iterasi
    //$i = 0;
    //Mengambil nilai dari query database
    //memulai pengaturan output PDF
    class PDF extends FPDF
    {
        //untuk pengaturan header halaman
        function Header()
        {
		}
		
	function Footer()
	{
		//$pdf->Ln();
		//atur posisi 1.5 cm dari bawah
		$this->SetY(-15);
	    //$pdf->Ln();
		//buat garis horizontal
		//$this->Line(25,$this->GetY(),200,$this->GetY());
		//Arial italic 9
		$this->SetFont('Arial','I',7);
		//nomor halaman
		//$this->Cell(0,26,'Created by BKD Kabupaten Brebes'.$this->PageNo().'',0,0,'R');
		//$this->Cell(0,24,'Created by BKD Kabupaten Brebes'.'',0,0,'R');
	}
	}
    //pengaturan ukuran kertas P = Portrait
    
	$pdf = new PDF('p','cm','legal');	
    //$pdf->Ln();
	//$pdf->AddPage();
	//$pdf->beginpage();
	//$this->Ln();
    
    //Ln() = untuk pindah baris
    //$pdf->Ln();
            //$pdf->Cell(19,1,'DATA NAMA DESA',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->ln(0);
            //$pdf->Cell(19,2,'DI PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
    //$pdf->Ln();
    //$pdf->SetFont('Arial','B',12);
    //$pdf->Cell(3,1,'Nomor','LRTB',0,'C');
    //$pdf->Cell(4,1,'Kecamatan','LRTB',0,'C');
    //$pdf->Cell(5,1,'D e s a','LRTB',0,'C');
    //$pdf->Cell(7,1,'Kepala Desa','LRTB',0,'C');
    //$pdf->Cell(4,1,'Jabatan','LRTB',0,'C');
    //$pdf->Ln();
    while($data=mysqli_fetch_array($db_query)) {    
    //$query2 ="SELECT * FROM eps_mastfip where B_02='$data[B_02]'";
    $db_query2 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where B_02='$data[B_02]'");
    while($data2=mysqli_fetch_array($db_query2)) {    
	//$depan=$data2[B_03A];
	//$depan2=$data2[B_03B];
	if($depan=$data2[B_03A]<>"-" && $depan2=$data2[B_03B]<>"-"){
		$depan3=$data2[B_03A]."."." ".$data2[B_03].","." ".$data2[B_03B];
	}elseif($depan=$data2[B_03A]<>"-" && $depan2=$data2[B_03B]=="-"){
		$depan3=$data2[B_03A]."."." ".$data2[B_03];
	}elseif($depan=$data2[B_03A]=="-" && $depan2=$data2[B_03B]<>"-"){
		$depan3=$data2[B_03].","." ".$data2[B_03B];
	}elseif($depan=$data2[B_03A]=="-" && $depan2=$data2[B_03B]=="-"){
		$depan3=$data2[B_03];
	}
    $db_query3 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data[F_07]'");
    while($data3=mysqli_fetch_array($db_query3)) {    
    $db_query4 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='$data[F_04]'");
    while($data4=mysqli_fetch_array($db_query4)) {    
    $db_query5 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_pp");
    while($data5=mysqli_fetch_array($db_query5)) {    
    $db_query6 = mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='$data[F_04]'"));
    $db_query7 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_mastfip where G_05B='$db_query6[NAMA]'");
    while($data7=mysqli_fetch_array($db_query7)) {    

	if($depan1=$data2[B_03A]<>"-" && $depan21=$data2[B_03B]<>"-"){
		$depan31=$data7[B_03A]."."." ".$data7[B_03].","." ".$data7[B_03B];
	}elseif($depan1=$data7[B_03A]<>"-" && $depan21=$data7[B_03B]=="-"){
		$depan31=$data7[B_03A]."."." ".$data7[B_03];
	}elseif($depan1=$data7[B_03A]=="-" && $depan21=$data7[B_03B]<>"-"){
		$depan31=$data7[B_03].","." ".$data7[B_03B];
	}elseif($depan1=$data7[B_03A]=="-" && $depan21=$data7[B_03B]=="-"){
		$depan31=$data7[B_03];
	}
    $db_query8 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tgolru where KODE='$data7[F_07]'");
    while($data8=mysqli_fetch_array($db_query8)) {    
			//$pdf = new PDF('p','cm','legal');	
			$pdf->AddPage();
            $pdf->SetFont('Arial','',14); //jenis font : Times New Romans, Bold, ukuran 14
            //untuk warna background Header
            $pdf->SetFillColor(255,255,255);
            //untuk warna text
            $pdf->SetTextColor(0,0,0);
			//$this->Ln();
			//$this->_newobj();
 			$pdf->Image('lambang.png',1.5,0.6,2.3,2.3);
			$pdf->Cell(20,0,'PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Ln(0);
            $pdf->SetFont('Arial','',19); //jenis font : Times New Romans, Bold, ukuran 14
			if(substr($data[F_07],0,1)=="3") {
			$pdf->Cell(20,1.4,'BADAN KEPEGAWAIAN DAERAH',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Ln(0);
            $pdf->SetFont('Arial','',11); //jenis font : Times New Romans, Bold, ukuran 14
			$pdf->Cell(20,2.6,'JL. R.A. KARTINI NO. 3 TELP. (0283) 672586 FAX. (0283) 671724',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Ln(0);
			$pdf->Cell(20,3.6,'BREBES 52212',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			} else {
            $pdf->SetFont('Arial','',24); //jenis font : Times New Romans, Bold, ukuran 14
			$pdf->Cell(20,1.4,'SEKRETARIAT DAERAH',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Ln(0);
            $pdf->SetFont('Arial','',11); //jenis font : Times New Romans, Bold, ukuran 14
			$pdf->Cell(20,2.6,'Jl. P. Diponegoro No. 141 Telp. (0283) 67031 - 671132 Fax. (0283) 672323',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Ln(0);
			$pdf->Cell(20,3.6,'BREBES 52212',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			}
			$pdf->Ln(0);
		$pdf->SetY(3.1);
		$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
		$pdf->SetY(3.19);
		$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
		$pdf->SetY(3.21);
		$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
		$pdf->SetY(3.23);
		$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
		$pdf->Ln(0);

			//$pdf->Cell(0.1);
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(11.8,1,''); //TBLR (untuk 			
			$pdf->Cell(6.7,1,'Brebes,       '.tgl_indonesia3($data['TGLSK']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

			$pdf->Cell(0.5,0.5,'',0,0,'L');
			//$pdf->Cell(0.5);
			$pdf->Cell(2,0.5,'Nomor',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			if(substr($data[F_07],0,1)=="3") {			
			$pdf->Cell(10,0.5,'822.3 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(10,0.5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			}
			$pdf->Cell(5.7,0.5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			
			$pdf->Cell(0.5);
			$pdf->Cell(2,0.5,'Lampiran',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,'-',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(1,0.5,'Yth.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(5.7,0.5,'BUPATI BREBES',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(2,0.5,'Perihal',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,'Kenaikan Gaji Berkala',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(1,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(5.7,0.5,'di',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(10.5,0.5,'An. Sdr.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->SetFont('Arial','U',11);
			$pdf->Cell(5.2,0.5,'B R E B E S',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->SetFont('Arial','U',11);
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(16.7,0.5,$depan3,0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->Cell(5.7,0.5,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(19.5,1,'',0,1,'L');
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			//$pdf->Text(50, 20, 'Hello World!');
			$pdf->MultiCell(16.7,0.5,''." "." "." "." "." "." "." "." "." "." "." "." ".'Dengan ini diberitahukan dengan hormat, berhubung dengan telah dipenuhinya masa kerja golongan dan syarat-syarat lainnya kepada :',0);
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			//$pdf->Cell(16.7,0.5,'golongan dan syarat-syarat lainnya kepada :',0,1,'L'); //TBLR (untuk 	
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			//kosong
			$pdf->Cell(6.4,0.2,'',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(11,0.2,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			//Nama
			$pdf->Cell(7.4,0.5,'1. N a m a',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,$depan3,0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//NIP
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'2. NIP',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,$data['B_02'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//Tempat Tanggal Lahir
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'3. Tempat / Tanggal Lahir',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,ucwords(strtolower($data2['B_04'])).","." ".tgl_indonesia($data2['B_05']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//Pangkat dan Golongan
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'4. Pangkat / Golongan Ruang',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			if($data[B_08]=="2") {
			$pdf->Cell(9,0.5,ucwords(strtolower($data3['PANJANG']))." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(9,0.5,'CPNS'." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			}
			//Jabatan
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'5. Jabatan',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->MultiCell(9,0.5,ucwords(strtolower($data['G_05B'])),0); //TBLR (untuk garis)=> B = Bottom,
			//Kantor
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'6. Kantor / Tempat',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$unit_kerja=$array_users['unit_kerja'];
			if (substr($data[NM],0,9)=="KECAMATAN") {
			$pdf->MultiCell(9,0.5,str_replace("Dan","dan",ucwords(strtolower($data['NM']))),0); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->MultiCell(9,0.5,str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Kabupaten Brebes',0); //TBLR (untuk garis)=> B = Bottom,
			}
			//Gaji Lama
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'7. Gaji Pokok Lama',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			if($data[B_08]=="1") {			
			$hasilgaji=0.8*$data[F_03];
			$pdf->Cell(9,0.5,'80% X '.rupiah($data['F_03'])." "."="." ".rupiah($hasilgaji),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(9,0.5,rupiah($data['F_03']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			}
			//atas
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(16.3,0.5,'( Atas Dasar Surat Keputusan tentang Gaji / Pangkat yang ditetapkan )',0,1,'L'); //TBLR (untuk 			
			//oleh pejabat
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(7,0.5,'a. Oleh Pejabat',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->MultiCell(9,0.5,ucwords(strtolower($data4['NAMA'])),0); //TBLR (untuk garis)=> B = Bottom,
			//tglsk
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(7,0.5,'b. Tanggal',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,tgl_indonesia($data['F_06']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//nosk
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(7,0.5,'c. Nomor',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,$data['F_05'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//tmt
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(7,0.5,'d. Tgl mulai berkunya gaji tersebut',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,tgl_indonesia($data['F_01']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//masakerja
			$pdf->Cell(3.2,0.5,'',0,0,'L');
			$pdf->Cell(7,0.5,'e. Masa Kerja Gol pada tgl tersebut',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,$data['F_02']." ".'Tahun'." ".$data['F_02A']." ".'Bulan',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//diberikan
			$pdf->SetFont('Arial','U',11);
			$pdf->Cell(2.8,1,'',0,0,'L');
			$pdf->Cell(16.7,1,'DIBERIKAN KENAIKAN GAJI BERKALA HINGGA MEMPEROLEH',0,1,'L'); //TBLR (untuk 			
			//Gaji Baru
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'8. Gaji Pokok Baru',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			if($data[B_08]=="1") {			
			$hasilgaji2=0.8*$data[GAPOK];
			$pdf->Cell(9,0.5,'80% X '.rupiah($data['GAPOK'])." "."="." ".rupiah($hasilgaji2),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(9,0.5,rupiah($data['GAPOK']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			}
			//berdasarkan masa kerja
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->Cell(7.4,0.5,'9. Berdasarkan Masa Kerja',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,$data['MSTHN']." ".'Tahun'." ".$data['MSBLN']." ".'Bulan',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//dalam gol ruang
			$pdf->Cell(2.6,0.5,'',0,0,'L');
			$pdf->Cell(7.6,0.5,'11. Dalam Golongan Ruang',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			if($data[B_08]=="2") {
			$pdf->Cell(9,0.5,$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(9,0.5,'CPNS'." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			}
			//mulai tgl
			$pdf->Cell(2.6,0.5,'',0,0,'L');
			$pdf->Cell(7.6,0.5,'11. Mulai Tanggal',0,0,'L'); //TBLR (untuk 			
			$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(9,0.5,tgl_indonesia($data['TMTSK']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(2.8,0.5,'',0,0,'L');
			$pdf->MultiCell(16.7,0.5,''." "." "." "." "." "." "." "." "." "." "." "." ".'Diharapkan agar sesuai dengan Pasal 1 Peraturan Pemerintah Nomor'." ".$data5['pp']." ".'kepada Pegawai tersebut dapat dibayarkan penghasilan berdasarkan gaji yang baru.',0);
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(10.5,0.5,'',0,0,'L');
			
			$pdf->Cell(9,0.5,strtoupper($data7['G_05B']),0,1,'C');
			$pdf->Cell(10.5,0.5,'',0,0,'L');
			$pdf->Cell(9,0.5,'KABUPATEN BREBES',0,1,'C');
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(19.5,0.5,'',0,1,'L');
			$pdf->Cell(10.5,0.5,'',0,0,'L');
			$pdf->Cell(9,0.5,$depan31,0,1,'C');
			$pdf->Cell(10.5,0.5,'',0,0,'L');
			$pdf->Cell(9,0.5,ucwords(strtolower($data8['PANJANG'])),0,1,'C');
			$pdf->Cell(10.5,0.5,'',0,0,'L');
			$pdf->Cell(9,0.5,'NIP. '.$data7['B_02'],0,1,'C');
			$pdf->Cell(0.5);
			if(substr($data[F_07],0,1)=="4") {
			if($data[NM]=="DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN" || $data[NM]=="INSPEKTORAT"){
			$pdf->Cell(19,0.5,'TEMBUSAN :',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'5. Kepala BKD Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'6. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'7. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->SetFont('Arial','U',11);
			$pdf->Cell(0.5);
			$pdf->Cell(11,0.5,'8. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(19,0.5,'TEMBUSAN :',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'5. Kepala BKD Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'6. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			if (substr($data[NM],0,9)=="KECAMATAN") {
			$pdf->MultiCell(19,0.5,'7. '.ucwords(strtolower(substr($data['NM'],2,5)))." ".ucwords(strtolower(substr($data['NM'],10,20)))." ".';',0);
			} else {
			$pdf->MultiCell(11,0.5,'7. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Kabupaten Brebes ;',0);
			}
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'8. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->SetFont('Arial','U',11);
			$pdf->Cell(0.5);
			//$pdf->Cell(0.4,0.5,'8.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(11,0.5,'9. Pertinggal.','B',1); //TBLR (untuk garis)=> B = Bottom,

			//$pdf->SetFont('Arial','I',20);
			//$pdf->Ln(0);
			//$pdf->Cell(20,3.6,'DRAFT UNTUK DIKOREKSI',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			}
			} else {
			if($data[NM]=="DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN" || $data[NM]=="INSPEKTORAT"){
			$pdf->Cell(19,0.5,'TEMBUSAN :',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'5. Kepala BKD Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'6. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'7. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->SetFont('Arial','U',11);
			$pdf->Cell(0.5);
			$pdf->Cell(11,0.5,'8. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
			} else {
			$pdf->Cell(19,0.5,'TEMBUSAN :',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'4. Inspektur Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'5. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(0.5);
			if (substr($data[NM],0,9)=="KECAMATAN") {
			$pdf->MultiCell(19,0.5,'6. '.ucwords(strtolower(substr($data['NM'],2,5)))." ".ucwords(strtolower(substr($data['NM'],10,20)))." ".';',0);
			} else {
			$pdf->MultiCell(11,0.5,'6. Kepala '.str_replace("Dan","dan",ucwords(strtolower($data['NM'])))." ".'Kabupaten Brebes ;',0);
			}
			$pdf->Cell(0.5);
			$pdf->Cell(19,0.5,'7. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
			//$pdf->SetFont('Arial','U',11);
			$pdf->Cell(0.5);
			//$pdf->Cell(0.4,0.5,'8.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
			$pdf->Cell(11,0.5,'8. Pertinggal.','B',1); //TBLR (untuk garis)=> B = Bottom,

			//$pdf->SetFont('Arial','I',20);
			//$pdf->Ln(0);
			//$pdf->Cell(20,3.6,'DRAFT UNTUK DIKOREKSI',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			
			}
			}
}
	}
	}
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