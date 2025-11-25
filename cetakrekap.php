<?php
	include'koneksi.php';
	include'fungsi.php';
	//print_r($_POST);
	ini_set('max_execution_time', 300); 
	//$kode=$_POST['kode'];
	$tglsurat=$_POST['tglsurat'];
		$tgl=substr($tglsurat,0,2);
		$bln=substr($tglsurat,3,2);
		$thn=substr($tglsurat,6,4);
		$tglsk = $thn."-".$bln."-".$tgl;
	
	$tglsurat2=$_POST['tglsurat2'];
		$tgl2=substr($tglsurat2,0,2);
		$bln2=substr($tglsurat2,3,2);
		$thn2=substr($tglsurat2,6,4);
		$tglsk2 = $thn2."-".$bln2."-".$tgl2;
    //$hasil2=mysql_fetch_array(mysql_query("select * FROM tb_surat where between tglsurat '$tglsurat' and '$tglsurat2'"));
?>
<br />
<center>REKAP JENIS SURAT MASUK TANGGAL SURAT <?php echo $tglsurat;?> SAMPAI DENGAN <?php echo $tglsurat2;?></center><br />
<table cellspacing="0" cellpadding="3" border="1" width="100%">
                         <thead>
                          <tr style="font-size:12px">
                            <th><center>No Agenda</center></th>
                            <th><center>Sifat Surat</center></th>
                            <th><center>Surat Dari</center></th>
                            <th><center>Nomor Surat</center></th>
                            <th><center>Tanggal Surat</center></th>
                            <th><center>Perihal</center></th>
                            <th><center>Lampiran</center></th>
                            <th><center>Tanggal Diterima</center></th>
                            <th><center>Isi Disposisi</center></th>
                            <th><center>Diteruskan Kepada</center></th>
                            <th><center>Tanggal Diteruskan</center></th>
                           </tr> 
                          </thead>
								<?php
                                $no=1;
                                $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat where  tglsurat between '$tglsk' and '$tglsk2' order by no_agenda");
                                while($baris_data=mysqli_fetch_array($hasil)){
	                                $cek=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_skpd where kodeskpd='".$baris_data['kodeskpd']."'"));
	               
	               
				                    //$cek3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$baris_data['kode_kasi']."'"));
                                    $ceksurat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$baris_data['kode']."'"));

									?>        
                                    <tr style="font-size:12px">
                                        <td align="center" valign="top"><?php echo $baris_data['no_agenda'];?></td>
                                        <td valign="top"><?php echo $ceksurat['jenis'];?></td>
                                        <td valign="top"><?php echo $cek['skpd'];?></td>
                                        <td valign="top"><?php echo $baris_data['nosurat'];?></td>
                                        <td valign="top"><?php echo tgl_indonesia2($baris_data['tglsurat']);?></td>
                                        <td valign="top"><?php echo $baris_data['perihal'];?></td>
                                        <td valign="top"><?php echo $baris_data['lampiran'];?></td>
                                        <td valign="top"><?php echo tgl_indonesia2($baris_data['tglditerima']);?></td>
										<td>
										<?php
										$si=1;
                                        $cek2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi_suratmasuk where tahun='".$baris_data['tahun']."' and no_agenda='".$baris_data['no_agenda']."' and disposisi='1'");      
			                                while($baris_data2=mysqli_fetch_array($cek2)){
											$cek4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi where kodedisposisi='".$baris_data2['kodedisposisi']."'"));	
                                            echo $si.'. '.$cek4['disposisi']
											?><br/>
                                            <?php $si++; } ?>
                                        </td>                               
                                        <td>
										<?php
										$sa=1;
                                        $cek2a=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where tahun='".$baris_data['tahun']."' and no_agenda='".$baris_data['no_agenda']."' and kasi='1'");      
			                                while($baris_data2a=mysqli_fetch_array($cek2a)){
											$cek4a=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$baris_data2a['kode_kasi']."'"));	
                                            echo $sa.'. '.$cek4a['kasi']
											?><br/>
                                            <?php $sa++; } ?>
                                        </td>
                                        <td><?php echo tgl_indonesia2($baris_data['tglditeruskan']);?></td>
                                    </tr>
                                    <?php $no++; } ?>
                	</table>
<script>
window.print() 
</script>                    
