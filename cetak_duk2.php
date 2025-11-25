<?php
include('koneksi.php');
include('fungsi.php');	
//print_r($_POST);
$tahun2=$_POST['tahun2'];
?>
<font style="font-family:Tahoma, Geneva, sans-serif">
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                      <td align="center">DAFTAR URUT KEPANGKATAN PEGAWAI NEGERI SIPIL<br />
                      PEMERINTAH KABUPATEN BREBES<br /></td>
                    </tr>
</table><br />
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                      <td width="20%">INSTANSI</td>
                      <td width="80%">:	DINAS PEMBERDAYAAN MASYARAKAT DAN DESA</td>
                    </tr>
                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                      <td width="20%">ALAMAT</td>
                      <td width="80%">:	<?php echo ucwords(strtoupper('Jalan GOR Nomor 02 Telpon (0283) 671796 Fax (0283) 6177595'));?></td>
                    </tr>
                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                      <td width="20%">PERIODE</td>
                      <td width="80%">:	31 DESEMBER <?php echo $_POST['tahun2'];?></td>
                    </tr>
                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
                      <td width="20%">BERLAKU TAHUN</td>
                      <td width="80%">:	<?php echo $_POST['tahun2']+1;?></td>
                    </tr>
</table><br />
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:10px; font-family:Tahoma, Geneva, sans-serif">
                    <td rowspan="2" align="center">NO</td>
                    <td rowspan="2" align="center">NAMA PEGAWAI<br />
                    NOMOR INDUK PEGAWAI</td>
                    <td colspan="2" align="center">PANGKAT</td>
                    <td colspan="2" align="center">JABATAN</td>
                    <td colspan="2" align="center">MASA KERJA</td>
                    <td colspan="3" align="center">LATIHAN JABATAN</td>
                    <td colspan="2" align="center">PENDIDIKAN</td>
                    <td rowspan="2" align="center">KET</td>
					</tr>
                    <tr style="font-size:10px; font-family:Tahoma, Geneva, sans-serif">
                    <td align="center">GOL RUANG</td>
                    <td align="center">TMT GOLONGAN</td>
                    <td align="center" width="20%">NAMA JABATAN</td>
                    <td align="center">TMT JABATAN</td>
                    <td align="center">THN</td>
                    <td align="center">BLN</td>
                    <td align="center">NAMA</td>
                    <td align="center" width="5%">TANGGAL</td>
                    <td align="center">JML<br />JAM</td>
                    <td align="center">TINGKAT/JURUSAN</td>
                    <td align="center">TAHUN</td>
					</tr>
				</thead>
				<?php
					  $no=isset($no)+1;	
                      $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_duk where tahun='$tahun2' order by kd_gol, tmt_gol, tmt_jabatan asc, msthn,msbln desc, kd_pendidikan, tgl_lulus asc");
                      while($baris_data=mysqli_fetch_array($hasil)){
                      $cekgol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_gol where KD_GOL='$baris_data[kd_gol]'"));
                      $status=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sts_peg where STS_PEG='$baris_data[sts_peg]'"));
                      //$jabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where KD_JABATAN='$baris_data[kd_jabatan]'"));
					  
                      //$latihan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_latihan where kd_latihan='$baris_data[kd_latihan]'"));
                      $pendidikan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_pendidikan where KD_PENDIDIKAN='$baris_data[kd_pendidikan]'"));
                      $status=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sts_peg where STS_PEG='$baris_data[sts_peg]'"));
					  //$jumlah=$baris_data['istri']+$baris_data['anak']+1;
                      $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_ttd where kd_kepala='$baris_data[posisi]'"));
                      ?>
                          <tr style="font-size:9px; font-family:Tahoma, Geneva, sans-serif">
                                  <td align="center" valign="top"><?php echo $no;?></td>
                                  <td valign="top">
        						  <?php
                                    $gdepan=$baris_data['gdepan'];
                                        if($gdepan=="-"){
                                            $gdepan="";
                                        }else{
                                            $gdepan=$gdepan.'.';
                                        }
                                    $gbelakang=$baris_data['gbelakang'];
                                        if($gbelakang=="-"){
                                            $gbelakang="";
                                        }else{
                                            $gbelakang=",".' '.$gbelakang;
                                        }
                                  ?>                            
								  <?php echo $gdepan.' '.$baris_data['nama'].$gbelakang;?><br />
                                  <?php echo $baris_data['nip'];?></td>
                                  <td align="center" valign="top"><?php echo $cekgol['GOL'];?></td>
                                  <td align="center" valign="top"><?php echo tgl_indonesia2($baris_data['tmt_gol']);?></td>
                                  <td valign="top"><?php echo $baris_data['nm2'];?></td>
                                  <td align="center" valign="top"><?php echo tgl_indonesia2($baris_data['tmt_jabatan']);?></td>
                                  <td align="center" valign="top"><?php echo $baris_data['msthn'];?></td>
                                  <td align="center" valign="top"><?php echo $baris_data['msbln'];?></td>
                                  <td valign="top"><?php echo $baris_data['namalat'];?></td>
                                  <td align="center" valign="top"><?php echo $baris_data['thn'];?></td>
                                  <td valign="top"><?php echo $baris_data['jmljam'];?></td>
                                  <td valign="top"><?php echo $pendidikan['PENDIDIKAN'];?><br /><?php echo $baris_data['jurusan'];?></td>
                                  <td valign="top"><?php echo tgl_indonesia2($baris_data['tgl_lulus']);?></td>
                                  <td align="center" valign="top"><?php echo $status['STATUS_PEG'];?></td>
                          </tr>
                 <?php $no++; } ?>
                
			</table><br />
			<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                          <tr style="font-size:10px; font-family:Tahoma, Geneva, sans-serif">
                          		<td width="30%"></td>
                          		<td width="30%"></td>
                          		<td width="40%" align="center">Brebes, 31 Desember <?php echo $_POST['tahun2'];?><br />
                                <?php if($ttd['jabatan2']=='-'){?>
                                	<?php echo $ttd['jabatan'];?><br /><br /><br /><br />
									<?php echo $ttd['nama'];?><br />
                                    <?php echo $ttd['pangkat'];?><br />
                                    NIP. <?php echo $ttd['nip'];?></td>
                                <?php }else{?>
                                	<?php echo $ttd['jabatan'];?><br /><br /><br /><br />
									<?php echo $ttd['nama'];?><br />
                                    <?php echo $ttd['pangkat'];?><br />
                                    NIP. <?php echo $ttd['nip'];?><br />
                                	<?php echo $ttd['jabatan2'];?>
                                <?php }?>    
                                    </td>
						  </tr>
			</table>
<script>
window.print() 
</script>
</font>