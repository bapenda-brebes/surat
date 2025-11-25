<?php
//print_r($_POST);
require_once 'koneksi.php';
require_once 'fungsi.php';
	
$id=$_GET['id'];
$arraysurat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_surat where id='".$_GET['id']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$arraysurat['kodeskpd']."'"));
//$kode=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jenis where kode_kasi='".$arraysurat['kode_kasi']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));
?>
<table cellspacing="0"  cellpadding="0" border="0" width="100%">
							<tr style="font-size:18px; font-family:Tahoma, Geneva, sans-serif">
							<td rowspan="4" width="10%"><img src="lambang3.png"></td>
							  <td align="center" colspan="2">PEMERINTAH KABUPATEN BREBES<br/>
                              <font style="font-family:Tahoma, Geneva, sans-serif; font-size:18px"><?php echo $kantor['nmkantor'];?><br/></font>
                              <font style="font-family:Tahoma, Geneva, sans-serif; font-size:12px"><?php echo $kantor['alamat'];?><br/></font>
                              <font style="font-family:Tahoma, Geneva, sans-serif; font-size:12px"><?php echo $kantor['kodepos'];?></font>
                              </td>
                            </tr>  
		</table>                            
<b><hr size="2px" color="#000000"></b><br />
<font style="font-family:Tahoma, Geneva, sans-serif; font-size:18px"><center>LEMBAR DISPOSISI</center></font><br />

		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left" width="25%">Surat Dari</td>
							  <td colspan="4"><?php echo $arrayskpd['skpd'];?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Tanggal Surat</td>
							  <td colspan="4"><?php echo tgl_indonesia2($arraysurat['tglsurat']);?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Nomor Surat</td>
							  <td colspan="4"><?php echo $arraysurat['nosurat'];?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Perihal</td>
							  <td colspan="4"><?php echo $arraysurat['perihal'];?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Diterima Tanggal</td>
							  <td colspan="4"><?php echo tgl_indonesia2($arraysurat['tglditerima']);?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Nomor Agenda</td>
							  <td colspan="4"><?php echo $arraysurat['no_agenda'];?></td>
							</tr>
    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
		<?php if($arraysurat['kode']=="1"){?>
          <td align="left" width="20%" style="border-right-style:none">SIFAT : <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Amat Segera</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none">SIFAT : <input type="text" style="border-color:#000; text-align:center" size="1"/> Amat Segera</td>
        <?php } ?>  
		<?php if($arraysurat['kode']=="2"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Segera</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Segera</td>
        <?php } ?>  
		<?php if($arraysurat['kode']=="3"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Biasa</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Biasa</td>
        <?php } ?>  
		<?php if($arraysurat['kode']=="4"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Rahasia</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Rahasia</td>
        <?php } ?>  
		<?php if($arraysurat['kode']=="5"){?>
          <td align="left" width="20%" style="border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Terbatas</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Terbatas</td>
        <?php } ?>  
    </tr>
    				<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                    	<td colspan="5">
                        <?php   
						$isi2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi");
                        while($baris_data2=mysqli_fetch_array($isi2)){
							$isi2a=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where kode_kasi='$baris_data2[kode_kasi]' and no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kode_kasi"));
                    	?>
                        <?php if($isi2a['kasi']==1){
							?>
                        <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> <?php echo $baris_data2['kasi'];?><br/>
                        <?php } else { ?>
                        <input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data2['kasi'];?><br/>
                        <?php } ?>
                    	<?php 
						} ?>
                        </td>
                    </tr>
    				<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                    	<td colspan="2" width="50%">
                        <?php   
						$isi=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi order by kodedisposisi");
                        while($baris_data=mysqli_fetch_array($isi)){
							$isi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi_suratmasuk where kodedisposisi='$baris_data[kodedisposisi]' and no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kodedisposisi"));
                    	?>
                        <?php if($isi2['disposisi']==1){
							?>
                        <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> <?php echo $baris_data['disposisi'];?><br/>
                        <?php } else { ?>
                        <input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data['disposisi'];?><br/>
                        <?php } ?>
                    	<?php 
						} ?>
                        </td>
						<td colspan="3" valign="top"><center>CATATAN</center><br /><br />
                        <font style="text-align:left"><?php echo $arraysurat['disposisi2'];?></font></td>
                    </tr>
                  </table><br/>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
    						<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="100%">
							  <?php $nmpejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi asc"));
                              echo $nmpejabat['kasi'];?></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%" height="8%">
    						<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <?php $disposisi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' order by kode_kasi asc"));?>
                              <?php if($disposisi['disposisi']==""){?>
								  <td align="center" width="100%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="100%" style="border-top:0" height="8%"><?php echo $disposisi['disposisi'];?></td>
                              <?php } ?>    

							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
    						<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="50%" style="border-top:0">
							  <?php $nmpejabat3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat['kode_kasi']."'+1"));
                              echo $nmpejabat3['kasi'];?></td>
							  <td align="center" width="50%" style="border-top:0">
							  <?php $nmpejabat4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat3['kode_kasi']."'+1"));
                              echo $nmpejabat4['kasi'];?></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%" height="8%">
    						<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <?php $disposisi3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kode_kasi='".$disposisi['kode_kasi']."'+1"));?>
                              <?php if($disposisi3['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi3['disposisi'];?></td>
                              <?php } ?>    

							  <?php $disposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='".$arraysurat['no_agenda']."' and tahun='".$arraysurat['tahun']."' and kode_kasi='".$disposisi3['kode_kasi']."'+1"));?>
                              <?php if($disposisi4['disposisi']==""){?>
								  <td align="center" width="50%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
                              <?php } else { ?>    
								  <td valign="top" width="50%" style="border-top:0" height="8%"><?php echo $disposisi4['disposisi'];?></td>
                              <?php } ?>    
							</tr>
		</table>
<script>
window.print() 
</script>