<?php
require('fpdf/fpdf.php');
$kdusul=$_POST[kdusul];
    session_start();
    include "koneksi.php";
    include "fungsi.php";
	$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
	$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
	$array_users=mysqli_fetch_array($query_users);
	//$array_users['alamat'];
     
    $query ="SELECT * FROM eps_berkala";
    $db_query = mysqli_query($GLOBALS["___mysqli_ston"], $query) or die("Query gagal");

class FPDF_CellFit extends FPDF {
	//Cell with horizontal scaling if text is too wide
	function CellFit($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='', $scale=false, $force=true)
	{
		//Get string width
		$str_width=$this->GetStringWidth($txt);

		//Calculate ratio to fit cell
		if($w==0)
			$w = $this->w-$this->rMargin-$this->x;
		$ratio = ($w-$this->cMargin*2)/$str_width;

		$fit = ($ratio < 1 || ($ratio > 1 && $force));
		if ($fit)
		{
			if ($scale)
			{
				//Calculate horizontal scaling
				$horiz_scale=$ratio*100.0;
				//Set horizontal scaling
				$this->_out(sprintf('BT %.2F Tz ET',$horiz_scale));
			}
			else
			{
				//Calculate character spacing in points
				$char_space=($w-$this->cMargin*2-$str_width)/max($this->MBGetStringLength($txt)-1,1)*$this->k;
				//Set character spacing
				$this->_out(sprintf('BT %.2F Tc ET',$char_space));
			}
			//Override user alignment (since text will fill up cell)
			$align='';
		}

		//Pass on to Cell method
		$this->Cell($w,$h,$txt,$border,$ln,$align,$fill,$link);

		//Reset character spacing/horizontal scaling
		if ($fit)
			$this->_out('BT '.($scale ? '100 Tz' : '0 Tc').' ET');
	}

	//Cell with horizontal scaling only if necessary
	function CellFitScale($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
		$this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,true,false);
	}

	//Cell with horizontal scaling always
	function CellFitScaleForce($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
		$this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,true,true);
	}

	//Cell with character spacing only if necessary
	function CellFitSpace($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
		$this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,false,false);
	}

	//Cell with character spacing always
	function CellFitSpaceForce($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
		//Same as calling CellFit directly
		$this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,false,true);
	}

	//Patch to also work with CJK double-byte text
	function MBGetStringLength($s)
	{
		if($this->CurrentFont['type']=='Type0')
		{
			$len = 0;
			$nbbytes = strlen($s);
			for ($i = 0; $i < $nbbytes; $i++)
			{
				if (ord($s[$i])<128)
					$len++;
				else
				{
					$len++;
					$i++;
				}
			}
			return $len;
		}
		else
			return strlen($s);
	}

}
$pdf = new FPDF_CellFit('P','mm','legal');
$pdf->AddPage();

$pdf->SetFont('Arial','',14);
$pdf->Image('lambang.png',15,9,23,23);
$pdf->Cell(45,5,'',0,0,'');
$pdf->Cell(120,5,'PEMERINTAH KABUPATEN BREBES',0,0,'C');
$pdf->Cell(30,5,'',0,1,'');
$pdf->SetFont('Arial','',16);
$pdf->Cell(45,7,'',0,0,'');
$pdf->CellFitScaleForce(120,7,$array_users['unit_kerja'],0,0,'');
$pdf->Cell(30,7,'',0,1,'');
$pdf->SetFont('Arial','',11);
$pdf->Cell(40,4,'',0,0,'');
$pdf->CellFitScaleForce(130,4,$array_users['alamat'],0,0,'');
$pdf->Cell(25,4,'',0,1,'');
$pdf->Cell(45,7,'',0,0,'');
$pdf->Cell(120,7,$array_users['kdpos'],0,0,'C');
$pdf->Cell(30,7,'',0,1,'');
		$pdf->SetY(33);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(34);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		$pdf->SetY(34.3);
		$pdf->Line(205,$pdf->GetY(),10,$pdf->GetY(),10);		
		
	$pdf->SetFont('Arial','',12);
	$pdf->Cell(113,10,''); //TBLR (untuk 			
	$select_users2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_usulkgb WHERE kdusul='$kdusul'");
	$data2=mysqli_fetch_array($select_users2);
	$pdf->Cell(72,20,'Brebes, '.tgl_indonesia($data2['tglusul']),0,1); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5,5,'',0,0,'L');
	//$pdf->Cell(0.5);
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(3,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//if(substr($data[F_07],0,1)=="3") {			
	$pdf->Cell(95,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//} else {
	//$pdf->Cell(10,0.5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	//}
	$pdf->Cell(62,5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	$pdf->Cell(5);
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(3,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(85,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(10,5,'Yth.',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(57,5,'Kepala Badan Kepegawaian Daerah',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5);
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(3,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(85,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(10,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(57,5,'Kabupaten Brebes',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(5);
	$pdf->Cell(20,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(3,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(85,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(10,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->Cell(57,5,'di',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(28,5,'',0,0,'L');
	$pdf->Cell(100,5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
	$pdf->SetFont('Arial','U',11);
	$pdf->Cell(52,5,'B R E B E S',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,
	
	
	
	$pdf->SetFont('Arial','U',14);
	$pdf->Cell(195,5,'',0,1,'L');
	$pdf->Cell(195,5,'',0,1,'L');
	$pdf->Cell(195,5,'SURAT PENGANTAR',0,1,'C');
	$pdf->SetFont('Arial','',12);
	$pdf->Cell(195,5,'Nomor : '.$data2['nousul'],0,1,'C');

$pdf->Output();

?>
