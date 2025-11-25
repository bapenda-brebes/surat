<?php
//print_r($_POST);
$kdusul=$_POST['kdusul'];
$tglsk=$_POST['tglsk'];
$tgl=substr($tglsk,0,2);
$bln=substr($tglsk,3,2);
$thn=substr($tglsk,6,4);
$tglsk2 = $thn."-".$bln."-".$tgl;
    //session_start();
	require_once 'koneksi.php';
	require_once 'fungsi.php';
    require_once 'fpdf/fpdf.php';
	//$input=mysql_query("update eps_generate set TGLSK='$tglsk2' where KDUSUL='$kdusul'") or die (mysql_error());
	$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update eps_berkala set TGLSK='$tglsk2' where kdusul='$kdusul'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	//$cari_kdusul=mysql_fetch_array(mysql_query("SELECT *FROM eps_usulkgb WHERE kdusul='$kdusul'"));
	$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
	$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
	$array_users=mysqli_fetch_array($query_users);
	$array_users['alamat'];
     
    $query ="SELECT * FROM eps_berkala where kdusul='$kdusul'";
    $db_query = mysqli_query($GLOBALS["___mysqli_ston"], $query) or die("Query gagal");
    //Variabel untuk iterasi
    //$i = 0;
    //Mengambil nilai dari query database
    //memulai pengaturan output PDF
    class PDF extends FPDF
    {
        //untuk pengaturan header halaman
        function Header()
        {
			$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
			$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
			$array_users=mysqli_fetch_array($query_users);
			//global $title;
            //Pengaturan Font Header
			if(substr($array_users['unit_kerja'],0,5)=="DINAS"){
			  $this->SetFont('Arial','',15); //jenis font : Times New Romans, Bold, ukuran 14
			  //untuk warna background Header
			  $this->SetFillColor(255,255,255);
			  //untuk warna text
			  $this->SetTextColor(0,0,0);
			  //$this->Ln();
			  //$this->_newobj();
			  $this->Image('lambang.png',1.5,0.6,2.3,2.3);
			  $this->Ln(0);
			  $this->Cell(20,0,'PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  $this->SetFont('Arial','',22);
			  $this->Cell(20,1.3,'DINAS PENDIDIKAN',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  $this->SetFont('Arial','',12); //jenis font : Times New Romans, Bold, ukuran 14
			  $this->Cell(20,2.5,$array_users['alamat'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  $this->Cell(20,3.4,$array_users['kdpos'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  //$this->SetFont('Arial','',12);
			  //$this->Cell(20,3.5,$array_users['kdpos'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  $pejabat="Kepala Dinas Pendidikan";
		  }else{
			  $this->SetFont('Arial','',13); //jenis font : Times New Romans, Bold, ukuran 14
			  //untuk warna background Header
			  $this->SetFillColor(255,255,255);
			  //untuk warna text
			  $this->SetTextColor(0,0,0);
			  //$this->Ln();
			  //$this->_newobj();
			  $this->Image('lambang.png',1.5,0.6,2.3,2.3);
			  $this->Cell(20,0,'PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  $this->SetFont('Arial','',16);
			  $this->Cell(20,1.2,'DINAS PENDIDIKAN',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  //$array_users['unit_kerja']='DINAS PERTANIAN, TANAMAN PANGAN DAN HORTIKULTURA';
			  $this->SetFont('Arial','',11);
			  if(substr($array_users['unit_kerja'],0,4)=="UPTD"){
				  $pecah=substr($array_users['unit_kerja'],27,30);
				  $this->Cell(20,2.4,'UNIT PELAKSANA TEKNIS DINAS KECAMATAN '."".$pecah,0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  }elseif(substr($array_users['unit_kerja'],0,3)=="SMP" || substr($array_users['unit_kerja'],0,3)=="SMA"){
				  $this->SetFont('Arial','',15);
				  $pecah=substr($array_users['unit_kerja'],0,3);
				  //$pecah2=substr($array_users[unit_kerja],6,1);
				  $pecah2=substr($array_users['unit_kerja'],5,30);
				  $this->Cell(20,2.4,$pecah." ".'NEGERI'." ".$pecah2,0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  }
			  $this->Ln(0);
			  $this->SetFont('Arial','',11); //jenis font : Times New Romans, Bold, ukuran 14
			  $this->Cell(20,3.5,$array_users['alamat']." ".$array_users['kdpos'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
			  //$this->SetFont('Arial','',12);
			  //$this->Cell(20,3.5,$array_users['kdpos'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			  $this->Ln(0);
		  }
		$this->SetY(3.1);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->SetY(3.19);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->SetY(3.21);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->SetY(3.23);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->Ln(0);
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
    $data6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb where KODE='$data[PEJABAT]'"));
	$pdf->AddPage();
	//$pdf->Cell(0.1);
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(11.8,1.5,''); //TBLR (untuk 			
	$pdf->Cell(7.7,1.5,'Brebes,       '.tgl_indonesia3($data['TGLSK']),0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

	$pdf->Cell(0.5,0.5,'',0,0,'L');
	//$pdf->Cell(0.5);
	$pdf->Cell(2,0.5,'Nomor',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	if(substr($data['F_07'],0,1)=="4") {			
	$pdf->Cell(10,0.5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->Cell(10,0.5,'822.3 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	}
	$pdf->Cell(6.7,0.5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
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
	$pdf->Cell(6.2,0.5,'B R E B E S',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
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
	$pdf->Cell(7.4,0.2,'',0,0,'L'); //TBLR (untuk 			
	$pdf->Cell(0.3,0.2,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(9,0.2,'',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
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
	if($data['B_08']=="2") {
	$pdf->Cell(9,0.5,ucwords(strtolower($data3['PANJANG']))." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->Cell(9,0.5,'Capeg'." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	}
	//Jabatan
	$pdf->Cell(2.8,0.5,'',0,0,'L');
	$pdf->Cell(7.4,0.5,'5. Jabatan',0,0,'L'); //TBLR (untuk 	
	if($data['G_05B']=="GURU SD" || $data['G_05B']=="GURU SMP" || $data['G_05B']=="GURU SMP" || $data['G_05B']=="GURU SMA" || $data['G_05B']=="GURU SMK"){
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(9,0.5,$data['G_05B'],0); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->MultiCell(9,0.5,str_replace("Upt","UPT",ucwords(strtolower($data['G_05B']))),0); //TBLR (untuk garis)=> B = Bottom,
	}
	//Kantor
	$pdf->Cell(2.8,0.5,'',0,0,'L');
	$pdf->Cell(7.4,0.5,'6. Kantor / Tempat',0,0,'L'); //TBLR (untuk 			
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$unit_kerja=$array_users['unit_kerja'];
	if (substr($data['NM'],0,9)=="KECAMATAN") {
	$pdf->MultiCell(9,0.5,str_replace("Dan","dan",strtoupper($data['NM'])),0); //TBLR (untuk garis)=> B = Bottom,
	} elseif (substr($data['NM'],0,3)=="SD ") {
	$pdf->MultiCell(9,0.5,str_replace("SD ","SDN ",strtoupper($data['NM'])),0); //TBLR (untuk garis)=> B = Bottom,
	} elseif (substr($data['NM'],0,4)=="SDLB") {
	$pdf->MultiCell(9,0.5,str_replace("SDLB","SDLB",strtoupper($data['NM'])),0); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->MultiCell(9,0.5,str_replace("Dan","dan",strtoupper($data['NM'])),0); //TBLR (untuk garis)=> B = Bottom,
	}
	//Gaji Lama
	$pdf->Cell(2.8,0.5,'',0,0,'L');
	$pdf->Cell(7.4,0.5,'7. Gaji Pokok Lama',0,0,'L'); //TBLR (untuk 			
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	if($data['B_08']=="1") {			
	$hasilgaji=0.8*$data['F_03'];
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
	$pdf->MultiCell(9,0.5,str_replace("Uptd","UPTD",str_replace("Pendidikan","",ucwords(strtolower($data4['NAMA'])))),0); //TBLR (untuk garis)=> B = Bottom,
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
	if($data['B_08']=="1") {			
	$hasilgaji2=0.8*$data['GAPOK'];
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
	$pdf->Cell(7.6,0.5,'10. Dalam Golongan Ruang',0,0,'L'); //TBLR (untuk 			
	$pdf->Cell(0.3,0.5,':',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	if($data['B_08']=="2") {
	$pdf->Cell(9,0.5,$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	} else {
	$pdf->Cell(9,0.5,'Capeg'." "."-"." ".$data3['NAMA'],0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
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
	$pdf->Cell(7.5,0.5,'',0,0,'L');
    //$data7=mysql_fetch_array(mysql_query("SELECT * FROM eps_tabpjb where KODE='$data[PEJABAT]'"));
	$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
	$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
	$array_users=mysqli_fetch_array($query_users);
	if(substr($array_users['unit_kerja'],0,5)=="DINAS"){
		$pejabat="KEPALA DINAS PENDIDIKAN";
	}else{
		if(substr($array_users['unit_kerja'],0,4)=="UPTD"){
			$pecah=substr($array_users['unit_kerja'],27,30);
			$pejabat="KEPALA UPTD PENDIDIKAN KECAMATAN ".$pecah;
		}elseif(substr($array_users['unit_kerja'],0,3)=="SMP" || substr($array_users['unit_kerja'],0,3)=="SMA" || substr($array_users['unit_kerja'],0,3)=="SMK"){
			$pecah=substr($array_users['unit_kerja'],0,3);
			$pecah2=substr($array_users['unit_kerja'],5,30);
			$pejabat="KEPALA $pecah NEGERI ".$pecah2;
		}
	}
	//if(substr($data6['NAMA'],0,8=="UPTD"
	//$pdf->Cell(13,0.5,'Kepala ',str_replace("Uptd","UPTD",str_replace("Pendidikan","",ucwords(strtolower($data4['NAMA'])))),0); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->Cell(13,0.5,str_replace("Pendidikan","",ucwords($pejabat['unit_kerja'])),0); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(13,0.5,str_replace("PENDIDIKAN","",($pejabat)),0,1,'C');
	//$pdf->Cell(13,0.5,str_replace("Smp","UPTD",ucwords(strtolower($data6['NAMA']))),0,1,'C');
	//$pdf->Cell(13,0.5,str_replace("Uptd","UPTD",ucwords(strtolower($data6['NAMA']))),0,1,'C');
	$pdf->Cell(7.5,0.5,'',0,0,'L');
	$pdf->Cell(13,0.5,'KABUPATEN BREBES',0,1,'C');
	if($array_users['an']){
		$pdf->Cell(7.5,0.5,'',0,0,'L');
		$pdf->Cell(13,0.5,$array_users['an'],0,1,'C');
	}
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(7.5,0.5,'',0,0,'L');
	$pdf->Cell(13,0.5,$array_users['nama_ttd'],0,1,'C');
	$pdf->Cell(7.5,0.5,'',0,0,'L');
	$pdf->Cell(13,0.5,$array_users['pangkat'],0,1,'C');
	$pdf->Cell(7.5,0.5,'',0,0,'L');
	$pdf->Cell(13,0.5,'NIP. '.$array_users['nip'],0,1,'C');
	$pdf->Cell(0.5);
	if($data['NM']=="DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN"){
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
	$pdf->Cell(19,0.5,'6. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->SetFont('Arial','U',11);
	$pdf->Cell(0.5);
	$pdf->Cell(11,0.5,'7. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
	} elseif($data['NM']=="INPSKETORAT"){
	$pdf->Cell(19,0.5,'TEMBUSAN :',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'1. Kepala Kantor Regional I BKN Yogyakarta ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'2. Kepala Kanwil Ditjen Perbendaharaan di Semarang ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'3. Kepala Kantor Pelayanan dan Perbendaharaan Negara di Tegal ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'4. Kepala DPPK Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'5. Kepala BKD Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'6. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->SetFont('Arial','U',11);
	$pdf->Cell(0.5);
	$pdf->Cell(11,0.5,'7. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
	} elseif($data['NM']=="BADAN KEPEGAWAIAN DAERAH"){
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
	$pdf->Cell(19,0.5,'6. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->SetFont('Arial','U',11);
	$pdf->Cell(0.5);
	$pdf->Cell(11,0.5,'7. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
	//} elseif($data[NM]<>"INPSKETORAT" && ($data[NM]<>"BADAN KEPEGAWAIAN DAERAH" && ($data[NM]<>"DINAS PENDAPATAN DAN PENGELOLAAN KEUANGAN"))) {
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
	$pdf->Cell(19,0.5,'6. Kepala BKD Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'7. Kepala Dinas Pendidikan Kabupaten Brebes ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(19,0.5,'8. Pegawai yang bersangkutan ;',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	//$pdf->SetFont('Arial','U',11);
	$pdf->Cell(0.5);
	//$pdf->Cell(0.4,0.5,'8.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(12,0.5,'9. Pertinggal.','B',0); //TBLR (untuk garis)=> B = Bottom,
	}
}
$pdf->Output();
?>



<!--$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Content();
$pdf->Output();-->