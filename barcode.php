<?php
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost", "root", "12345"));
mysqli_select_db($GLOBALS["___mysqli_ston"], pdf);
 
$sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from ktp where id='2'");
$data=mysqli_fetch_array($sql);
 
$nama="$data[nama]";
$gambar=$data['foto'];
 
define('FPDF_FONTPATH', 'fpdf/font/');
require('code39.php');
 
$tgl = date('D,d-F-Y');
 
$pdf = new PDF_Code39();
 
$pdf->Open();
$pdf->addPage(L);
 
$pdf->setFont('Arial','',20);
 
$pdf->Image('foto/' . $gambar,10,10,80);
 
$pdf->Code39(100, 30, $nama);
 
//$pdf->Code39(100, 30, 'Test');
 
$pdf->Output();
 
?>