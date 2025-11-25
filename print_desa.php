<?php
    session_start();
    include "koneksi.php";
    require('fpdf/fpdf.php');
     
    $query ="SELECT * FROM eps_berkala";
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
			//global $title;
            //Pengaturan Font Header
            $this->SetFont('Arial','',18); //jenis font : Times New Romans, Bold, ukuran 14
            //untuk warna background Header
            $this->SetFillColor(255,255,255);
            //untuk warna text
            $this->SetTextColor(0,0,0);
			//$this->Ln();
			//$this->_newobj();
 			$this->Image('lambang.png',1.5,0.6,2.3,2.3);
			$this->Cell(20,0,'PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
            $this->SetFont('Arial','',22); //jenis font : Times New Romans, Bold, ukuran 14
			$this->Cell(20,1.3,'BADAN KEPEGAWAIAN DAERAH',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
            $this->SetFont('Arial','',12); //jenis font : Times New Romans, Bold, ukuran 14
            $this->Cell(20,2.4,'Jl. R.A Kartini No. 3A Telp. (0283) 672586 Brebes',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
			$this->SetFont('Arial','',12);
            $this->Cell(20,3.5,'BREBES 52212',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
		$this->SetY(3.1);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->SetY(3.12);
		$this->Line(1,$this->GetY(),20.5,$this->GetY());		
		$this->SetY(3.14);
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
		$this->SetFont('Arial','I',9);
		//nomor halaman
		$this->Cell(0,26,'Halaman '.$this->PageNo().'',0,0,'R');
	}
	}
    //pengaturan ukuran kertas P = Portrait
    $pdf = new PDF('P','cm','Legal');
	
    $pdf->Ln();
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
    while($data=mysqli_fetch_array($db_query))
    {
			$pdf->AddPage();
			$pdf->SetFont('Arial','U');
			//$pdf->Cell(20,1.5,'Brebes, '.$data[TGLSK],1,'T','R'); //TBLR (untuk garis)=> B = Bottom,
			$address = '
				Address Line 1
				Address Line 2
				City
				Postcode';
			$pdf->MultiCell(20, 2.7, $address, 1, 'L');
			
			$version = '
				Version 
				1.0
				06/05/2011';
			$pdf->MultiCell(10, 2.7, $version, 1, 'R');
			//$pdf->Ln(0);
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