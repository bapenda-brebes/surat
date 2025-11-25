<?php
//print_r($_POST);
    $dbserver="localhost";
    $dbusername="root";
    $dbpassword="";
    $dbname="penjagaan";
    $koneksi=($GLOBALS["___mysqli_ston"] = mysqli_connect($dbserver, $dbusername, $dbpassword)) or die(mysqli_error($GLOBALS["___mysqli_ston"]));
    mysqli_select_db($GLOBALS["___mysqli_ston"], $dbname) or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	include('fungsi.php');
$tahun=$_POST['tahun'];
$kd_bulan=$_POST['kd_bulan'];
$tglsk=$_POST['tgl_cetak'];//01-10-2016
  $tgl21=substr($tglsk,0,2);
  $bln21=substr($tglsk,3,2);
  $thn21=substr($tglsk,6,4);
  $tglsk2 = $thn21."-".$bln21."-".$tgl21;
	$cek2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_bulan where kd_bulan='".$_POST['kd_bulan']."'"));
	$cek=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_ttd where tahun='".$_POST['tahun']."'"));
		if ($cek) {
			$input=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_ttd set tahun='".$_POST['tahun']."', tgl_cetak='$tglsk2' where tahun='$tahun'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
		}	
?>
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td align="center">DAFTAR URUT KEPANGKATAN PEGAWAI NEGERI SIPIL<br />
                      PEMERINTAH KABUPATEN BREBES<br /></td>
                    </tr>
</table><br />
<table cellspacing="0"  cellpadding="0" border="0"  width="100%">
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td width="20%">INSTANSI</td>
                      <td width="80%">:	SETDA KABUPATEN BREBES</td>
                    </tr>
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td width="20%">ALAMAT</td>
                      <td width="80%">:	JL P. DIPONEGORO NO. 141 BREBES</td>
                    </tr>
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td width="20%">PERIODE</td>
                      <td width="80%">:	31 DESEMBER <?php echo $_POST['tahun2'];?></td>
                    </tr>
                    <tr style="font-size:12px; font-family:'Bookman Old Style'">
                      <td width="20%">BERLAKU TAHUN</td>
                      <td width="80%">:	<?php echo $_POST['tahun']+1;?></td>
                    </tr>
</table><br />
			<table cellspacing="0"  cellpadding="2" border="1"  width="100%">
                 <thead>
                    <tr style="font-size:10px; font-family:'Bookman Old Style'">
                    <td rowspan="2" align="center">NO</td>
                    <td rowspan="2" align="center">NAMA PEGAWAI<br />
                    NOMOR INDUK PEGAWAI</td>
                    <td colspan="2" align="center">PANGKAT</td>
                    <td colspan="2" align="center">JABATAN</td>
                    <td colspan="2" align="center">MASA KERJA</td>
                    <td colspan="3" align="center">LATIHAN JABATAN</td>
                    <td colspan="2" align="center">PENDIDIKAN</td>
                    <td rowspan="2" align="center">TEMPAT<br />TGL LAHIR</td>
                    <td rowspan="2" align="center">CATATAN MUTASI<br />
                    KEPEGAWAIAN</td>
                    <td rowspan="2" align="center">KET</td>
					</tr>
                    <tr style="font-size:10px">
                    <td align="center">GOL RUANG</td>
                    <td align="center">TMT GOLONGAN</td>
                    <td align="center">NAMA JABATAN / UNIT ORGANISASI</td>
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
					  $no=$no+1;	
                      $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_data where tahun='$tahun' and kd_bulan='$kd_bulan' order by kd_gol, tmt_gol");
                      while($baris_data=mysqli_fetch_array($hasil)){
                      $cekgol=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_gol where KD_GOL='$baris_data[kd_gol]'"));
                      $status=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_sts_peg where STS_PEG='$baris_data[sts_peg]'"));
                      $jabatan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jabatan where KD_JABATAN='$baris_data[kd_jabatan]'"));
                      $latihan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_latihan where kd_latihan='$baris_data[kd_latihan]'"));
                      $pendidikan=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_pendidikan where KD_PENDIDIKAN='$baris_data[kd_pendidikan]'"));
					  $jumlah=$baris_data['istri']+$baris_data['anak']+1;
                      $ttd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_ttd where tahun='$tahun'"));
                      ?>
                          <tr style="font-size:9px; font-family:'Bookman Old Style'">
                                  <td align="center"><?php echo $no;?></td>
                                  <td>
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
                                  <td align="center"><?php echo $cekgol['GOL'];?></td>
                                  <td align="center"><?php echo tgl_indonesia2($baris_data['tmt_gol']);?></td>
                                  <td><?php echo $baris_data['nm2'];?><br /><?php echo $baris_data['nm'];?></td>
                                  <td align="center"><?php echo tgl_indonesia2($baris_data['tmt_jabatan']);?></td>
                                  <td align="center"><?php echo $baris_data['mstahun'];?></td>
                                  <td align="center"><?php echo $baris_data['msbulan'];?></td>
                                  <td><?php echo $latihan['latihan'];?></td>
                                  <td align="center"><?php echo tgl_indonesia2($baris_data['thnlatihan']);?></td>
                                  <td><?php echo $baris_data['jamlatihan'];?></td>
                                  <td><?php echo $pendidikan['PENDIDIKAN'];?><br /><?php echo $baris_data['jurusan'];?></td>
                                  <td><?php echo $baris_data['thnpendidikan'];?></td>
                                  <td><?php echo $baris_data['tmplahir'];?><br /><?php echo tgl_indonesia2($baris_data['tgllahir']);?></td>
                                  <td><?php echo $baris_data['catatan'];?></td>
                                  <td></td>
                          </tr>
                 <?php $no++; } ?>
                
			</table><br />
			<table cellspacing="0"  cellpadding="2" border="0"  width="100%">
                          <tr style="font-size:10px; font-family:'Bookman Old Style'">
                          		<td width="30%"></td>
                          		<td width="30%"></td>
                          		<td width="40%" align="center">Brebes, 31 Desember <?php echo $_POST['tahun'];?><br />
                                Kepala Bagian Organisasi<br />
                                Setda Kabupaten Brebes<br /><br /><br /><br />
                                <?php echo $ttd['nama'];?><br />
                                <?php echo $ttd['pangkat'];?><br />
                                NIP. <?php echo $ttd['nip'];?></td>
						  </tr>
			</table>
<script>
window.print() 
</script>