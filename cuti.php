<?php
//print_r($_POST);
	include('koneksi.php');
	include('fungsi.php');
?>
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td align="center">DAFTAR PNS CUTI<br />
                      DINAS PEMBERDAYAAN MASYARAKAT DAN DESA KABUPATEN BREBES<br /></td>
                    </tr>
</table><br />
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
						<td align="center">NO</td>
						<td align="center">NIP</td>
						<td align="center">NAMA</td>
						<td align="center">JENIS CUTI</td>
						<td align="center">MULAI TANGGAL</td>
						<td align="center">SAMPAI TANGGAL</td>
						<td align="center">JABATAN</td>
					</tr>
				</thead>
				<?php
					  $no=isset($no)+1;	
                      $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rcuti order by tgl1");
                      while($baris_data=mysqli_fetch_array($hasil)){
                      $ceknama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_data where nip='$baris_data[nip]'"));
                      $cekjabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_rjabatan where nip='".$baris_data['nip']."' order by nourut desc"));
                      $jeniscuti=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_cuti3 where kd_cuti='$baris_data[kd_cuti]'"));
                      $jabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where KD_JABATAN='".$cekjabatan['kd_jabatan']."'"));
                      //$latihan=mysql_fetch_array(mysql_query("select * FROM tb_latihan where kd_latihan='$baris_data[kd_latihan]'"));
                      //$pendidikan=mysql_fetch_array(mysql_query("select * FROM tb_pendidikan where KD_PENDIDIKAN='$baris_data[kd_pendidikan]'"));
					  //$jumlah=$baris_data['istri']+$baris_data['anak']+1;
                      //$ttd=mysql_fetch_array(mysql_query("select * FROM tb_ttd where tahun='$tahun'"));
                      ?>
                          <tr style="font-size:9px; font-family:'Bookman Old Style'">
                                  <td align="center"><?php echo $no;?></td>
                                  <td><?php echo $baris_data['nip'];?></td>
                                  <td>
        						  <?php
                                    $gdepan=$ceknama['gdepan'];
                                        if($gdepan=="-"){
                                            $gdepan="";
                                        }else{
                                            $gdepan=$gdepan.'.';
                                        }
                                    $gbelakang=$ceknama['gbelakang'];
                                        if($gbelakang=="-"){
                                            $gbelakang="";
                                        }else{
                                            $gbelakang=",".' '.$gbelakang;
                                        }
                                  ?>                            
								  <?php echo $gdepan.' '.$ceknama['nama'].$gbelakang;?></td>
                                  <td><?php echo $jeniscuti['cuti'];?></td>
                                  <td align="center"><?php echo tgl_indonesia2($baris_data['tgl1']);?></td>
                                  <td align="center"><?php echo tgl_indonesia2($baris_data['tgl2']);?></td>
                                  <td><?php echo $jabatan['JABATAN'];?></td>
                          </tr>
                 <?php $no++; } ?>
                
			</table><br />
<script>
window.print() 
</script>
