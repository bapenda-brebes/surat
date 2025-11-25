<?php

	define('FPDF_FONTPATH', 'fpdf/font/');
	require('fpdf/fpdf.php');
	
	$pdf=new FPDF('P','cm',"Legal");
	$pdf->Open();
	$pdf->AddPage();
	$pdf->AliasNbPages();
	$pdf->SetMargins(1,1,1);
	$pdf->SetFont('times','B',12);

	$pdf->Cell(0,0.9,'Laporan Barang',0,0,'C');
	$pdf->Ln();	
	$tgl=date('Y-m-d');
	$pdf->SetFont('times','B',8);

	$pdf->SetFont('times','B',10);
	$pdf->Cell(1,0.6,"NO",'LTR',0,'C');
	$pdf->Cell(8,0.6,"NAMA",'LTR',0,'L');
	$pdf->Cell(1.8,0.6,"SATUAN",'LTR',0,'C');	
	$pdf->Cell(2.1,0.6,"STOK",'LTR',0,'C');
	$pdf->Ln();	
	
	$pdf->SetFont('times','',10);
	$pdf->Cell(1,0.6,"1",'LTR',0,'C');
	$pdf->Cell(8,0.6,"Buku Tulis Matematika Kualitas ABCD Kiki 80 gram 1 Lusin ",'LTR',0,'L');
	$pdf->Cell(1.8,0.6,"Lusin",'LTR',0,'C');	
	$pdf->Cell(2.1,0.6,"100",'LTR',0,'C');

	
	$pdf->Output();
	
?>