<?php
	include('koneksi.php');
	include('fungsi.php');
  $nip=$_GET['nip'];
  $baris_data2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_data where nip='$nip'"));

	  $tglsk1=$baris_data2['tgllahir'];//2010-01-01
	  $tgl211=substr($tglsk1,0,4);
	  $bln211=substr($tglsk1,5,2);
	  $thn211=substr($tglsk1,8,2);
	  $tglsk21 = $thn211."-".$bln211."-".$tgl211;
  $skpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rjabatan where nip='$nip' order by nourut desc"));
  $gol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rpangkat where nip='$nip' order by tmt desc"));  
	  $tglsk=$gol['tmt'];//2010-01-01
	  $tgl21=substr($tglsk,0,4);
	  $bln21=substr($tglsk,5,2);
	  $thn21=substr($tglsk,8,2);
	  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
  $cekgol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_gol where KD_GOL='$gol[kd_gol]'"));
	  $gdepan=$baris_data2['gdepan'];
		  if($gdepan=="-"){
			  $gdepan="";
		  }else{
			  $gdepan=$gdepan.'.';
		  }
	  $gbelakang=$baris_data2['gbelakang'];
		  if($gbelakang=="-"){
			  $gbelakang="";
		  }else{
			  $gbelakang=",".' '.$gbelakang;
		  }
  $jabatansaatini=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where KD_JABATAN='".$skpd['kd_jabatan']."'"));  
	//$cek2=mysql_fetch_array(mysql_query("select * from tb_bulan where kd_bulan='".$_POST['kd_bulan']."'"));
	//$cek=mysql_fetch_array(mysql_query("select * from tb_ttd where tahun='".$_POST['tahun']."'"));
?>
<?php
// http://cariprogram.blogspot.com
// nuramijaya@gmail.com
require_once('tcpdf/tcpdf.php');
//Page orientation (P=portrait, L=landscape).

$pdf = new TCPDF('P', 'mm', 'F4', true, 'UTF-8', false);

//$pdf->SetFont('dejavusans', '', 10);
$pdf->SetFont('times', '', 8);

$pdf->setHeaderData('',0,'','',array(0,0,0), array(255,255,255) );  

$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);

$pdf->AddPage();
$html = '
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
      <tr style="font-size:12px; font-family:Bookman Old Style">
        <td width="100%" align="center">BIODATA ASN</td></tr>
      <tr style="font-size:10px; font-family:Bookman Old Style">
        <td width="20%">NIP</td><td width="1%">:</td><td width="80%">'.$nip.'</td></tr>
      <tr style="font-size:10px; font-family:Bookman Old Style">
        <td width="20%">NAMA</td><td width="1%">:</td><td width="80%">'.$gdepan.' '.$baris_data2['nama'].''.$gbelakang.'</td></tr>
      <tr style="font-size:10px; font-family:Bookman Old Style">
        <td width="20%">TEMPAT/TGL LAHIR</td><td width="1%">:</td><td width="80%">'.$baris_data2['tmplahir'].', '.$tglsk21.'</td></tr>
      <tr style="font-size:10px; font-family:Bookman Old Style">
        <td width="20%">GOLONGAN/TMT</td><td width="1%">:</td><td width="80%">'.$cekgol['GOL'].' - '.$cekgol['PANGKAT'].' / '.$tglsk2.'</td></tr>
      <tr style="font-size:10px; font-family:Bookman Old Style">
        <td width="20%">JABATAN SAAT INI</td><td width="1%">:</td><td width="80%">'.$jabatansaatini['JABATAN'].'</td></tr>
</table><br><br>
RIWAYAT PANGKAT<br>
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:8px; font-family:Bookman Old Style">
                    <td align="center" width="3%">NO</td>
                    <td align="center" width="40%">PANGKAT</td>
                    <td align="center" width="37%">TMT</td>
                    <td align="center" width="20%">MASA KERJA</td>
					</tr>
				</thead>';
					  $noooo=isset($noooo)+1;	
                      $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rpangkat where nip='$nip' order by tmt");
                      while($baris_data6=mysqli_fetch_array($hasil)){
						  $pendi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_gol where KD_GOL='$baris_data6[kd_gol]'"));
						  $tglsk=$baris_data6['tmt'];//2010-01-01
						  $tgl21=substr($tglsk,0,4);
						  $bln21=substr($tglsk,5,2);
						  $thn21=substr($tglsk,8,2);
						  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
                          $html.='<tr style="font-size:8px; font-family:Bookman Old Style">
                                  <td align="center" width="3%">'.$noooo.'</td>
                                  <td width="40%">'.$pendi['GOL'].' - '.$pendi['PANGKAT'].'</td>
                                  <td width="37%">'.$tglsk2.'</td>
                                  <td width="20%" align="center">'.$baris_data6['msthn'].' Tahun '.$baris_data6['msbln'].' Bulan</td>
                          </tr>';
                      $noooo++ ; }     

			$html.='</table><br><br>
RIWAYAT JABATAN<br>
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:8px; font-family:Bookman Old Style">
                    <td align="center" width="3%">NO</td>
                    <td align="center" width="70%">NAMA JABATAN</td>
                    <td align="center" width="10%">ESELON</td>
                    <td align="center" width="17%">TMT</td>
					</tr>
				</thead>';
					  $no=isset($no)+1;	
                      $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rjabatan where nip='$nip' order by tmt_jabatan");
                      while($baris_data=mysqli_fetch_array($hasil)){
  						$carijabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where KD_JABATAN='".$baris_data['kd_jabatan']."'"));  
						  $tglsk=$baris_data['tmt_jabatan'];//2010-01-01
						  $tgl21=substr($tglsk,0,4);
						  $bln21=substr($tglsk,5,2);
						  $thn21=substr($tglsk,8,2);
						  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
                          $html.='<tr style="font-size:8px; font-family:Bookman Old Style">
                                  <td align="center" width="3%">'.$no.'</td>
                                  <td width="70%">'.$carijabatan['JABATAN'].'</td>
                                  <td width="10%" align="center">'.$baris_data['eselon'].'</td>
                                  <td width="17%" align="center">'.$tglsk2.'</td>
                          </tr>';
                      $no++ ; }     

			$html.='</table><br><br>
RIWAYAT PENDIDIKAN<br>
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:8px; font-family:Bookman Old Style">
                    <td align="center" width="3%">NO</td>
                    <td align="center" width="30%">PENDIDIKAN</td>
                    <td align="center" width="50%">NAMA SEKOLAH</td>
                    <td align="center" width="17%">TAHUN LULUS</td>
					</tr>
				</thead>';
					  $noo=isset($noo)+1;	
                      $hasil2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rpendidikan where nip='$nip' order by nourut");
                      while($baris_data3=mysqli_fetch_array($hasil2)){
						  $pend=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_pendidikan where KD_PENDIDIKAN='$baris_data3[kd_pendidikan]'"));
						  $tglsk=$baris_data3['tgl_lulus'];//2010-01-01
						  $tgl21=substr($tglsk,0,4);
						  $bln21=substr($tglsk,5,2);
						  $thn21=substr($tglsk,8,2);
						  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
                          $html.='<tr style="font-size:8px; font-family:Bookman Old Style">
                                  <td align="center" width="3%">'.$noo.'</td>
                                  <td width="30%">'.$pend['PENDIDIKAN'].'</td>
                                  <td width="50%">'.$baris_data3['nmsekolah'].'</td>
                                  <td width="17%">'.$tglsk2.'</td>
                          </tr>';
                      $noo++ ; }     

			$html.='</table><br><br>
RIWAYAT DIKLAT STRUKTURAL<br>
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:8px; font-family:Bookman Old Style">
                    <td align="center" width="3%">NO</td>
                    <td align="center" width="40%">NAMA DIKLAT</td>
                    <td align="center" width="40%">TEMPAT</td>
                    <td align="center" width="17%">TAHUN</td>
					</tr>
				</thead>';
					  $nooo=isset($nooo)+1;	
                      $hasil3=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rlatstruk where nip='$nip' order by nourut");
                      while($baris_data4=mysqli_fetch_array($hasil3)){
						  $pends=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_latihan where kd_latihan='$baris_data4[kd_latihan]'"));
						  //$tglsk=$baris_data4['A_09'];//2010-01-01
						  //$tgl21=substr($tglsk,0,4);
						  //$bln21=substr($tglsk,5,2);
						  //$thn21=substr($tglsk,8,2);
						  //$tglsk2 = $thn21."-".$bln21."-".$tgl21;
                          $html.='<tr style="font-size:8px; font-family:Bookman Old Style">
                                  <td align="center" width="3%">'.$nooo.'</td>
                                  <td width="40%">'.$pends['latihan'].'</td>
                                  <td width="40%">'.$baris_data4['tempat'].'</td>
                                  <td width="17%">'.$baris_data4['tahun'].'</td>
                          </tr>';               
                      $nooo++ ; }     

			$html.='</table><br><br>
RIWAYAT DIKLAT TEKNIS<br>
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:8px; font-family:Bookman Old Style">
                    <td align="center" width="3%">NO</td>
                    <td align="center" width="40%">NAMA DIKLAT</td>
                    <td align="center" width="40%">TEMPAT</td>
                    <td align="center" width="17%">TAHUN</td>
					</tr>
				</thead>';
					  $nooooo=isset($nooooo)+1;	
                      $hasil4=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rlatteknis where nip='$nip' order by nourut");
                      while($baris_data5=mysqli_fetch_array($hasil4)){
						  //$pends=mysql_fetch_array(mysql_query("select * FROM eps_tabstru where KOD='$baris_data5[A_01]'"));
						  $tgl21=substr($tglsk,0,4);
						  $bln21=substr($tglsk,5,2);
						  $thn21=substr($tglsk,8,2);
						  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
                          $html.='<tr style="font-size:8px; font-family:Bookman Old Style">
                                  <td align="center" width="3%">'.$nooooo.'</td>
                                  <td width="40%">'.$baris_data5['kd_latihan'].'</td>
                                  <td width="40%">'.$baris_data5['tempat'].'</td>
                                  <td width="17%">'.$baris_data5['tahun'].'</td>
                          </tr>';                
                      $nooooo++ ; }     
			$html.='</table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->lastPage();

$pdf->AddPage();

$html = '';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->lastPage();

//$pdf->Output('print.pdf', 'F');
$pdf->Output('print.pdf', 'I');
?>