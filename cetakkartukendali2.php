<?php
//print_r($_POST);
	include('fungsi.php');
	include('koneksi.php');
$id=$_POST['id'];
$arraysurat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_suratkeluar where id='".$_POST['id']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$arraysurat['kodeskpd']."'"));
$arraypejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi where kode_kasi='".$arraysurat['kode_kasi']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));
?>
<table cellspacing="0" border="0"  width="100%">
<tr style="font-size:12px">
<td rowspan="3" width="10%"><img src="lambang3.png"></td>
<td valign="bottom" width="70%">KARTU KENDALI SURAT KELUAR</td><td align="right" width="20%" rowspan="3"></td></tr>
<tr style="font-size:12px"><td><?php echo $kantor['nmkantor'];?></td></tr>
<tr style="font-size:12px"><td valign="top">KABUPATEN BREBES</td></tr>
</table>
<table cellspacing="0" cellpadding="3" border="1"  width="100%">
                    <tr style="font-size:12px">
                      <td align="left">Indeks :<br /> <?php echo $arraysurat['indeks'];?></td>
                      <td align="left">Kode :<br /> <?php echo $arraysurat['kodekla'];?></td>
                      <td align="left">Nomor Urut :<br /> <?php echo $arraysurat['no_agenda'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left" colspan="3">Perihal : <br />
					  <?php echo $arraysurat['perihal'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left" colspan="3">Isi Ringkas : <br />
					  <?php echo $arraysurat['perihal'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left" colspan="3">Kepada : <br />
					  <?php echo $arrayskpd['skpd'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Pengolah :<br /> <?php echo $arraypejabat['kasi'];?></td>
                      <td align="left">Tgl Surat :<br /> <?php echo tgl_indonesia($arraysurat['tglsurat']);?></td>
                      <td align="left">Lampiran :<br /> <?php echo $arraysurat['lampiran'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left" colspan="3">Catatan : <br />
					  <?php echo $arraysurat['catatan'];?></td>
                    </tr>
</table>
<script>
window.print() 
</script>