<?php
$kdusul=$_POST['kdusul'];
//echo $kdusul;
//session_start();
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'fpdf/pengantar.php';

$select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
$query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
$array_users=mysqli_fetch_array($query_users);
//$array_users['alamat'];
 
$query ="SELECT * FROM eps_ijinbelajar";
$db_query = mysqli_query($GLOBALS["___mysqli_ston"], $query) or die("Query gagal");

//$txt_short = 'BADAN KEPEGAWAIAN DAERAH';
//$txt_long = 'pdf text is way too long.';
$pdf = new FPDF_CellFit('P','cm','legal');
$pdf->AddPage();
//$pdf->Image('lambang.png',1.5,0.6,2.3,2.3);
//$pdf->SetFillColor(0xff,0xff,0x99);
$pdf->SetFont('Arial','',14);
$pdf->Image('lambang2.png',1.8,0.8,7,6.5);
$pdf->Cell(4.5,0.5,'',0,0,'');
$pdf->Cell(12,0.5,'PEMERINTAH KABUPATEN BREBES',0,0,'C');
$pdf->Cell(3,0.5,'',0,1,'');
$pdf->SetFont('Arial','',16);
$pdf->Cell(4.5,0.7,'',0,0,'');
$pdf->CellFitScaleForce(12,0.7,$array_users['unit_kerja'],0,0,'');
$pdf->Cell(3,0.7,'',0,1,'');
$pdf->SetFont('Arial','',11);
$pdf->Cell(4,0.4,'',0,0,'');
$pdf->CellFitScaleForce(13,0.4,$array_users['alamat'],0,0,'');
$pdf->Cell(2.5,0.4,'',0,1,'');
$pdf->Cell(4.5,0.7,'',0,0,'');
$pdf->Cell(12,0.7,$array_users['kdpos'],0,0,'C');
$pdf->Cell(3,0.7,'',0,1,'');

//$pdf->CellFitScaleForce(0,10,$txt_long,1,1,'',1);
$pdf->Ln();
$pdf->SetY(3.3);
$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
$pdf->SetY(3.39);
$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
$pdf->SetY(3.41);
$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
$pdf->SetY(3.41);
$pdf->Line(1,$pdf->GetY(),20.5,$pdf->GetY());		
$pdf->Ln(0);

$pdf->SetMargins(1,1,1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(11.3,1,''); //TBLR (untuk 			
$select_users2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_usulijinbelajar WHERE kdusul='$kdusul'");
$data2=mysqli_fetch_array($select_users2);
$pdf->Cell(7.2,2,'Brebes, '.tgl_indonesia($data2['tglusul']),0,1); //TBLR (untuk garis)=> B = Bottom,
$pdf->Cell(0.5,0.5,'',0,0,'L');
//$pdf->Cell(0.5);
$pdf->Cell(2,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
$pdf->Cell(0.3,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
//if(substr($data[F_07],0,1)=="3") {			
$pdf->Cell(9.5,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
//} else {
//$pdf->Cell(10,0.5,'822.4 /',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
//}
$pdf->Cell(6.2,0.5,'Kepada',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,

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
$pdf->Cell(10,0.5,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
$pdf->SetFont('Arial','U',11);
$pdf->Cell(5.2,0.5,'B R E B E S',0,1,'L'); //TBLR (untuk garis)=> B = Bottom,



$pdf->SetFont('Arial','U',14);
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'SURAT PENGANTAR',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(19.5,0.5,'Nomor : '.$data2['nousul'],0,1,'C');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
//$tgl=date('Y-m-d');
//$pdf->SetFont('Arial','B',8);


$select_users2=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_usulijinbelajar WHERE kdusul='$kdusul'");
$data2=mysqli_fetch_array($select_users2);
$pdf->SetMargins(2,1,1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(1,1,'',0,0,'C');
$pdf->Cell(2,1,'No',1,0,'C');
$pdf->Cell(7.5,1,'Jenis Surat Yang Dikirim',1,0,'C');
$pdf->Cell(4,1,'Banyaknya',1,0,'C');
$pdf->Cell(4.5,1,'Keterangan',1,1,'C');
/*
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->multiCell(2,6,'1',1,'C');
$pdf->SetXY($x + 2, $y);
$pdf->multiCell(8,1,'Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim Jenis Surat Yang Dikirim ',1);
$pdf->SetXY($x + 10, $y);
$pdf->multiCell(4,6,'5 buah ',1,'C');
$pdf->SetXY($x + 14, $y);
$pdf->multiCell(5.5,6,'5 buah ',1,'C');
$pdf->Cell(2,0.5,'No','LR',0,'C');
$pdf->Cell(8.5,0.5,'Jenis Surat Yang Dikirim',1,0,'C');
$pdf->Cell(4,0.5,'Banyaknya',1,0,'C');
$pdf->Cell(5,0.5,'Keterangan',1,1,'C');*/
$pdf->SetFont('Arial','',12);
//$pdf->SetMargins(3,1,1);
$pdf->SetWidths(array(2, 7.5, 4, 4.5));
$pdf->SetHeight(1);
$pdf->SetAligns(array('C','J','C','J'));
$pdf->Row(array("1", $data2['perihal'],$data2['jml']." ".'berkas terlampir', 'Dikirim dengan hormat untuk mendapatkan penyelesaian lebih lanjut'));
$pdf->Ln(0);

$select_users21=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_usulijinbelajar WHERE kdusul='$kdusul'");
$data21=mysqli_fetch_array($select_users21);
$select_users212=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM users WHERE kode_user='$data21[kode_user]'");
$data212=mysqli_fetch_array($select_users212);
$select_users2121=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabpjb WHERE KODE='$data212[kode]'");
$data2121=mysqli_fetch_array($select_users2121);

$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(18,0.5,'',0,1,'L');
$pdf->SetWidths(array(9, 9));
$pdf->SetHeight(1);
$pdf->SetAligns(array('C','C'));
//$pdf->Row(array("1", $data2['perihal'],$data2['jml']." ".'berkas terlampir', 'Dikirim dengan hormat untuk mendapatkan penyelesaian lebih lanjut'));

//$pdf->Cell(9.5,0.5,'',0,0,'C');

if(substr($data2121['NAMA'],0,5)=="CAMAT") {
$pdf->Row3(array(" ", str_replace("Dan","dan",ucwords(strtolower($data2121['NAMA'])))));
} elseif(substr($data2121['NAMA'],7,5)=="BKBPP") {
$pdf->Row3(array(" ", str_replace("Bkbpp","BKBPP",ucwords(strtolower($data2121['NAMA'])))));
} elseif(substr($data2121['NAMA'],0,13)=="KEPALA BAGIAN") {
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,'An. Sekretaris Daerah',0,1,'C');
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,'Asisten Administrasi',0,1,'C');
$pdf->Row3(array(" ", (ub.'.'." ". (str_replace("Dan","dan",ucwords(strtolower($data2121['NAMA'])))))));
} else {
$pdf->Row3(array(" ",$data2121['NAMA']));
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,'KABUPATEN BREBES',0,1,'C');
//$pdf->Cell(10,0.5,str_replace("Dan","dan",ucwords(strtolower($data2121['NAMA']))),1,1,'C');
//$pdf->Row(array(l(10,0.5,'Kepala Dinas Pertanian Tanaman Pangan dan Hortikultura',1,1);
}
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,$array_users['an'],0,1,'C');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(19.5,0.5,'',0,1,'L');
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,$array_users['nama_ttd'],0,1,'C');
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,$array_users['pangkat'],0,1,'C');
$pdf->Cell(9,0.5,'',0,0,'L');
$pdf->Cell(9,0.5,'NIP. '.$array_users['nip'],0,1,'C');
$pdf->Cell(0.5);


$pdf->Output();
?>
