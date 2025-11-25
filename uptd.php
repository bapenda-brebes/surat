<?php
//print_r($_POST);
$kdusul=$_POST[kdusul];
//echo $kdusul;
    session_start();
    include "koneksi.php";
    include "fungsi.php";
    require('fpdf/fpdf.php');
	//require('fpdf/mc_table.php');
	//$cari_kdusul=mysql_fetch_array(mysql_query("SELECT *FROM eps_usulkgb WHERE kdusul='$kdusul'"));
	$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
	$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
	$array_users=mysqli_fetch_array($query_users);
	$array_users['alamat'];
     
    $query ="SELECT * FROM eps_berkala";
    $db_query = mysqli_query($GLOBALS["___mysqli_ston"], $query) or die("Query gagal");
    //Variabel untuk iterasi
    //$i = 0;
    //Mengambil nilai dari query database
    //memulai pengaturan output PDF
    class PDF extends FPDF
    {
	//untuk pengaturan header halaman
    var $widths;
	var $aligns;
	
	function Header()
        {
			$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
			$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
			$array_users=mysqli_fetch_array($query_users);
			//global $title;
            //Pengaturan Font Header
            $this->SetFont('Arial','',14); //jenis font : Times New Romans, Bold, ukuran 14
            //untuk warna background Header
            $this->SetFillColor(255,255,255);
            //untuk warna text
            $this->SetTextColor(0,0,0);
			//$this->Ln();
			//$this->_newobj();
 			$this->Image('lambang.png',1.5,0.6,2.3,2.3);
			$this->Cell(20,0,'PEMERINTAH KABUPATEN BREBES',0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
			//$array_users['unit_kerja']='DINAS PERTANIAN, TANAMAN PANGAN DAN HORTIKULTURA';
			if(strlen($array_users['unit_kerja'])<20){
				$this->SetFont('Arial','',22,12); //jenis font : Times New Romans, Bold, ukuran 14
			}elseif(strlen($array_users['unit_kerja'])<30){
				$this->SetFont('Arial','',18,12); //jenis font : Times New Romans, Bold, ukuran 14
			}elseif(strlen($array_users['unit_kerja'])<40){
				$this->SetFont('Arial','',15,12); //jenis font : Times New Romans, Bold, ukuran 14
			}else{
				$this->SetFont('Arial','',13,12); //jenis font : Times New Romans, Bold, ukuran 14
			}
			$this->Cell(20,1.3,$array_users['unit_kerja'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
            $this->SetFont('Arial','',12); //jenis font : Times New Romans, Bold, ukuran 14
            $this->Cell(20,2.4,$array_users['alamat'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
			$this->SetFont('Arial','',12);
            $this->Cell(20,3.5,$array_users['kdpos'],0,'T','C'); //TBLR (untuk garis)=> B = Bottom,
			$this->Ln(0);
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
	
	function SetWidths($w)
	{
		//Set the array of column widths
		$this->widths=$w;
	}
	
	function SetAligns($a)
	{
		//Set the array of column alignments
		$this->aligns=$a;
	}
	
	function SetHeight($h) { 
		//Set the array of column widths 
						//Set the array of column heights 
		$this->height=$h; 
	} 
	
	
	function Row($data)
	{
		//Calculate the height of the row
		$nb=1;
		for($i=0;$i<count($data);$i++)
			$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
		$h=1*$nb;
		//Issue a page break first if needed
		$this->CheckPageBreak($h);
		//Draw the cells of the row
		for($i=0;$i<count($data);$i++)
		{
			$w=$this->widths[$i];
			$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'J';
			//Save the current position
			$x=$this->GetX();
			$y=$this->GetY();
			//Draw the border
			$this->Rect($x,$y,$w,$h);
			//Print the text
			$this->MultiCell($w,1,$data[$i],0,$a);
			//Put the position to the right of the cell
			$this->SetXY($x+$w,$y);
		}
		//Go to the next line
		$this->Ln($h);
	}
//abcd
	function Row2($data2)
	{
		//Calculate the height of the row
		$nb2=1;
		for($i=0;$i<count($data2);$i++)
			$nb2=max($nb2,$this->NbLines($this->widths[$i],$data2[$i]));
		$h2=1.5*$nb2;
		//Issue a page break first if needed
		$this->CheckPageBreak($h2);
		//Draw the cells of the row
		for($i=0;$i<count($data2);$i++)
		{
			$w2=$this->widths[$i];
			$a2=isset($this->aligns[$i]) ? $this->aligns[$i] : 'J';
			//Save the current position
			$x2=$this->GetX();
			$y2=$this->GetY();
			//Draw the border
			$this->Rect($x2,$y2,$w2,$h2);
			//Print the text
			$this->MultiCell($w2,0.5,$data2[$i],0,$a2);
			//Put the position to the right of the cell
			$this->SetXY($x2+$w2,$y2);
		}
		//Go to the next line
		$this->Ln($h2);
	}
//abcd	
	function CheckPageBreak($h)
	{
		//If the height h would cause an overflow, add a new page immediately
		if($this->GetY()+$h>$this->PageBreakTrigger)
			$this->AddPage($this->CurOrientation);
	}
	
	function NbLines($w,$txt)
	{
		//Computes the number of lines a MultiCell of width w will take
		$cw=&$this->CurrentFont['cw'];
		if($w==0)
			$w=$this->w-$this->rMargin-$this->x;
		$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
		$s=str_replace("\r",'',$txt);
		$nb=strlen($s);
		if($nb>0 and $s[$nb-1]=="\n")
			$nb--;
		$sep=-1;
		$i=0;
		$j=0;
		$l=0;
		$nl=1;
		while($i<$nb)
		{
			$c=$s[$i];
			if($c=="\n")
			{
				$i++;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
				continue;
			}
			if($c==' ')
				$sep=$i;
			$l+=$cw[$c];
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
				}
				else
					$i=$sep+1;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
			}
			else
				$i++;
		}
		return $nl;
	}
	}
    //pengaturan ukuran kertas P = Portrait
    
	//$pdf=new PDF_MC_Table('P','cm',"Legal");
	$pdf = new PDF('P','cm','legal');	
	$pdf->Open();
	$pdf->AddPage();
	$pdf->AliasNbPages();
	$pdf->SetMargins(1,1,1);
	$pdf->SetFont('Arial','',12);
	$pdf->Cell(11.3,1,''); //TBLR (untuk 			
	$select_users2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_usulkgb WHERE kdusul='$kdusul'");
	$data2=mysqli_fetch_array($select_users2);
	$pdf->Cell(6.7,2.5,'Brebes, '.tgl_indonesia($data2['tglusul']),0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5,0.5,'',0,0,'L');
	//$pdf->Cell(0.5);
	$pdf->Cell(2,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.3,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//if(substr($data[F_07],0,1)=="3") {			
	$pdf->Cell(9.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//} else {
	//$pdf->Cell(10,0.5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//}
	$pdf->Cell(5.7,0.5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(0.5);
	$pdf->Cell(2,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.3,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(1,0.5,'Yth.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5.7,0.5,'Kepala Badan Kepegawaian Daerah',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(2,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.3,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(1,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5.7,0.5,'Kabupaten Brebes',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.5);
	$pdf->Cell(2,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(0.3,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(8.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(1,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5.7,0.5,'di',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(2.8,0.5,'',0,0,'L');
	$pdf->Cell(10.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',11);
	$pdf->Cell(5.2,0.5,'B R E B E S',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	
	
	$pdf->SetFont('Arial','U',14);
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'SURAT PENGANTAR',0,1,'C');
	$pdf->SetFont('Arial','',12);
	$pdf->Cell(19.5,0.5,'Nomor : '.$data2['nousul'],0,1,'C');
	$pdf->Ln();	
	//$tgl=date('Y-m-d');
	//$pdf->SetFont('Arial','B',8);

	$pdf->SetFont('Arial','',12);
	$pdf->SetMargins(1,1,1);
	$pdf->SetWidths(array(2, 8, 5, 4.5));
	$pdf->SetHeight(1);
	$pdf->SetAligns(array('C','C','C','C'));
	$pdf->Row(array("No", "Jenis surat yang dikirim", "Banyaknya", "Keterangan"));
	//$pdf->Row(array('1','2','3','4'));
	//$pdf->MultiCell(0,0.5,0,0,0);
	//$pdf->Ln(0);
	$pdf->SetFont('Arial','',12);
	$pdf->SetWidths(array(2, 8, 5, 4.5));
	$pdf->SetHeight(1);
	$pdf->SetAligns(array('C','J','C','J'));
	$pdf->Row2(array('1','Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim ', 'Dikirim dengan hormat guna seperlunya','Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim '));


	$select_users21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_usulkgb WHERE kdusul='$kdusul'");
	$data21=mysqli_fetch_array($select_users21);
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(9.5,0.5,'',0,0,'L');
	
	if(substr($array_users['unit_kerja'],0,9)=="KECAMATAN") {
	$pdf->Cell(10,0.5,str_replace("Dan","dan",ucwords(strtolower($array_users['unit_kerja']))),0,1,'C');
	} else {
	$pdf->Cell(10,0.5,'Kepala '."".str_replace("Dan","dan",ucwords(strtolower($array_users['unit_kerja']))),0,1,'C');
	}
	$pdf->Cell(9.5,0.5,'',0,0,'L');
	$pdf->Cell(10,0.5,'Kabupaten Brebes',0,1,'C');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(19.5,0.5,'',0,1,'L');
	$pdf->Cell(9.5,0.5,'',0,0,'L');
	$pdf->Cell(10,0.5,$array_users['nama_ttd'],0,1,'C');
	$pdf->Cell(9.5,0.5,'',0,0,'L');
	$pdf->Cell(10,0.5,$array_users['pangkat'],0,1,'C');
	$pdf->Cell(9.5,0.5,'',0,0,'L');
	$pdf->Cell(10,0.5,'NIP. '.$array_users['nip'],0,1,'C');
	$pdf->Cell(0.5);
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