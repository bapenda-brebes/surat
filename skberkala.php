<?
include('fungsi.php');
mysql_connect("localhost","binpeg","binpeg");
mysql_select_db("simpeg");
$kdusul=$_POST[kdusul];
//print_r($_POST);
$tgl2=substr($tglagen,0,2);
$bln2=substr($tglagen,3,2);
$thn2=substr($tglagen,6,4);
$tglsurat = $thn2."-".$bln2."-".$tgl2;
//echo $kdusul;
?>
<?
//$input=mysql_query("update tb_desa set tgl_cetak='$tglsurat' where kd_des='$desa'");
$nmskpd=mysql_fetch_array(mysql_query("SELECT * FROM eps_usulkgb WHERE kdusul='$kdusul'"));
$nmskpd2=mysql_fetch_array(mysql_query("SELECT * FROM aksesskpd WHERE kode_user='$nmskpd[kode_user]'"));
$nmskpd3=mysql_fetch_array(mysql_query("SELECT * FROM eps_tablok WHERE KD='$nmskpd2[kdlokasi]'"));
$nmskpd4=mysql_fetch_array(mysql_query("SELECT * FROM tb_alamat WHERE kode_user='$nmskpd[kode_user]'"));
//$nmdesa=mysql_fetch_array(mysql_query("SELECT desa,kades FROM tb_desa WHERE kd_des='$desa'"));
$nmpns=mysql_query("SELECT * FROM eps_berkala WHERE kdusul='$kdusul'");
while($nmpns_array=mysql_fetch_array($nmpns)){
?>
<link href="css/print.css" rel="stylesheet" type="text/css" />
<style type="text/css" media="print">  
       table thead {  
		   border-bottom: 1px solid #969BA5;
       }  
	   table thead tr td{
		   border-bottom: 1px solid #969BA5;
	   }
.huruf2 {
	font-family: Tahoma, Geneva, sans-serif;
	font-size: 12px;
}
.hurufttd {
	font-family: Tahoma, Geneva, sans-serif;
	font-size: 12px;
}
.garisbawah {
	border-bottom-style: 1px solid #969BA5;
	border-bottom-color: #333;
}
.aa {
	border-bottom-style: solid;
	border-bottom-color: #000;
}
</style>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr><td rowspan="5" align="center"><img src="images/lambang.png"/></td></tr>
	<tr><td align="center" style="font-size:16px">PEMERINTAH KABUPATEN BREBES</td></tr>
    <? if ($nmpns_array[F_07]>="41") { ?>
	<tr><td align="center" style="font-size:14px">SEKRETARIAT DAERAH</td></tr>
	<tr><td align="center" style="font-size:12px">Jl. P. Diponegoro Nomor 141 Telp. (0283) 671031 - 671032 Brebes</td></tr>
	<tr><td align="center" style="font-size:12px">BREBES 52212</td></tr>
	<? } else { ?>
	<tr><td align="center" style="font-size:14px">BADAN KEPEGAWAIAN DAERAH</td></tr>
	<tr><td align="center" style="font-size:12px">Jl. R.A Kartini Nomor 3A Telp. (0283) 672586 Brebes</td></tr>
	<tr><td align="center" style="font-size:12px">BREBES 52212</td></tr>
<hr/>
	<? } ?>
    <? } ?>
</table>
<hr/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr><td rowspan="5" align="center"></td></tr>
	<tr><td align="center" style="font-size:16px"><u>SURAT PENGANTAR</u></td></tr>
</table>


