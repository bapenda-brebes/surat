<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
	
$id=$_GET['id'];
$arraysurat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_surat where id='".$_GET['id']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$arraysurat['kodeskpd']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));
?>
<table cellspacing="0" border="0"  width="100%">
<tr style="font-size:12px">
<td rowspan="3" width="10%"><img src="lambang3.png"></td>
<td valign="bottom" width="70%">KARTU KENDALI SURAT MASUK</td><td align="right" width="20%" rowspan="3"></td></tr>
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
                      <td align="left" colspan="3">Isi Ringkas : <br />
					  <?php echo $arraysurat['perihal'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left" colspan="3">Dari : <br />
					  <?php echo $arrayskpd['skpd'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                      <td align="left">Tanggal Surat :<br /> <?php echo tgl_indonesia($arraysurat['tglsurat']);?></td>
                      <td align="left">Nomor Surat :<br /> <?php echo $arraysurat['nosurat'];?></td>
                      <td align="left">Lampiran :<br /> <?php echo $arraysurat['lampiran'];?></td>
                    </tr>
                    <tr style="font-size:12px">
                    <td align="left">Pengolah :<br /> 
                    <?php
						$arraypejabat=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kasi='1'");
						while($baris_data=mysqli_fetch_array($arraypejabat)){
							$cekkode=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi where kode_kasi='".$baris_data['kode_kasi']."' order by kode_kasi"));
							//echo $baris_data['kasi']; }
?>					
                      <?php echo $cekkode['kasi'];?><br /><?php } ?></td>
                      <td align="left">Tgl Diteruskan :<br /> <?php echo tgl_indonesia($arraysurat['tglditeruskan']);?></td>
                      <td align="left">Tanda Terima : <br /></td>
                    </tr>
</table>
<script>
window.print() 
</script>