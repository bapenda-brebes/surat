<?php
//print_r($_POST);
require_once 'koneksi.php';
require_once 'fungsi.php';
	
$kode=$_POST['kode'];
$tahun=$_POST['tahun'];
$kodeskpd=$_POST['kodeskpd'];
$nosurat=$_POST['nosurat'];
$perihal=$_POST['perihal'];
$indeks=$_POST['indeks'];
$kodekla=$_POST['kodekla'];
$lampiran=$_POST['lampiran'];

$tgl_diterima=$_POST['tglditerima'];
$tgla=substr($tgl_diterima,0,2);
$blna=substr($tgl_diterima,3,2);
$thna=substr($tgl_diterima,6,4);
$tglska = $thna."-".$blna."-".$tgla;

$hitung1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_tahun where tahun='$tahun'"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_surat where tahun='$tahun'");
$jumlah_record=mysqli_num_rows($hitung);
	if($hitung1['mulaino']==''){
			$no=($jumlah_record)+1;
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}

	} else {
			$no=($jumlah_record)+$hitung1['mulaino'];
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}
	}
$tgl_surat=$_POST['tglsurat'];
$tgl=substr($tgl_surat,0,2);
$bln=substr($tgl_surat,3,2);
$thn=substr($tgl_surat,6,4);
$tglsk = $thn."-".$bln."-".$tgl;

//$nama_gambar=$_FILES['gambar']['name'];
//$uploaddir='./gambar/';
//$alamatfile=$uploaddir.$nama_gambar;
//move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile);

$a=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_disposisi order by kodedisposisi");
	while($cek=mysqli_fetch_array($a)){
	$sql_simpan2=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_disposisi_suratmasuk values ('$cek[kodedisposisi]','$no', '$tahun','')");
	}
$b=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_kasi order by kode_kasi");
	while($cek2=mysqli_fetch_array($b)){
	$sql_simpan21=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_kasi_suratmasuk values ('$cek2[kode_kasi]','$no', '$tahun','','')");
	}
$sql_simpan=mysqli_query($GLOBALS["___mysqli_ston"], "insert into tb_surat values ('','$no', '$kode', '$tahun', '$kodeskpd', '$nosurat', '$tglsk', '$perihal', '$indeks', '$tglska','$kodekla','$lampiran','','','')") ;

	

$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd where kodeskpd='".$_POST['kodeskpd']."'"));
$kantor=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kantor"));

//$carinoagenda=mysql_fetch_array(mysql_query("SELECT * FROM tb_surat where tahun='".$_POST['tahun']."' and kode='".$_POST['kode']."' and kodeskpd='".$_POST['kodeskpd']."' and nosurat='".$_POST['nosurat']."' and indeks='".$_POST['indeks']."' and kodekla='".$_POST['kodekla']."' and tglsurat='$tglsk' and lampiran='".$_POST['lampiran']."' and perihal='".$_POST['perihal']."' and tglditerima='$tglska'"));

$nama_gambar=$_FILES['gambar']['name'];
$uploaddir='./gambar/';
$alamatfile=$uploaddir.$nama_gambar;

	if (move_uploaded_file($_FILES['gambar']['tmp_name'],$alamatfile)) {
		$input2=mysqli_query($GLOBALS["___mysqli_ston"], "update tb_surat set gambar_user='$alamatfile' where no_agenda='$no' and tahun='$tahun'")or die (mysqli_error($GLOBALS["___mysqli_ston"]));
	}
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
							  <td colspan="4"><?php echo $tgl_surat;?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Nomor Surat</td>
							  <td colspan="4"><?php echo $nosurat;?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Perihal</td>
							  <td colspan="4"><?php echo $perihal;?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Diterima Tanggal</td>
							  <td colspan="4"><?php echo $tgl_diterima;?></td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="left">Nomor Agenda</td>
							  <td colspan="4"><?php echo $no;?></td>
							</tr>
    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
		<?php if($kode=="1"){?>
          <td align="left" width="20%" style="border-right-style:none">SIFAT : <input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Amat Segera</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none">SIFAT : <input type="text" style="border-color:#000; text-align:center" size="1"/> Amat Segera</td>
        <?php } ?>  
		<?php if($kode=="2"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Segera</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Segera</td>
        <?php } ?>  
		<?php if($kode=="3"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Biasa</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Biasa</td>
        <?php } ?>  
		<?php if($kode=="4"){?>
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Rahasia</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-right-style:none; border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Rahasia</td>
        <?php } ?>  
		<?php if($kode=="5"){?>
          <td align="left" width="20%" style="border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1" value="&radic;"/> Terbatas</td>
		<?php }else{?>      
          <td align="left" width="20%" style="border-left-style:none"><input type="text" style="border-color:#000; text-align:center" size="1"/> Terbatas</td>
        <?php } ?>  
    </tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
								<td colspan="5">
								<?php   
								$isi2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi in (1,4,5,6) order by kode_kasi ");
								while($baris_data2=mysqli_fetch_array($isi2)){
								?>
								<input type="text" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data2['kasi'];?><br/>
								<?php } ?>
								</td>
							</tr>
		                    <tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
								<td colspan="2" width="50%">
								<?php   
								$isi=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_disposisi order by kodedisposisi");
								while($baris_data=mysqli_fetch_array($isi)){
								?>
								<input type="text" class="form control" style="border-color:#000; text-align:center" size="1"/> <?php echo $baris_data['disposisi'];?><br/>
								<?php } ?>
								</td>
								<td valign="top" align="center" colspan="3">CATATAN</td>
							</tr>
                  </table><br/>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="100%">
							  <?php $nmpejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi asc"));
                              echo $nmpejabat['kasi'];?></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="100%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="33%" style="border-top:0">
							  	<?php $nmpejabat3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat['kode_kasi']."'+3"));
                              	echo $nmpejabat3['kasi'];?>
							  </td>
							  <td align="center" width="33%" style="border-top:0">
							    <?php $nmpejabat4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat['kode_kasi']."'+4"));
                                echo $nmpejabat4['kasi'];?>
							  </td>
							  <td align="center" width="33%" style="border-top:0">
							    <?php $nmpejabat4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$nmpejabat['kode_kasi']."'+5"));
                                echo $nmpejabat4['kasi'];?>
							  </td>
							</tr>
		</table>
		<table cellspacing="0"  cellpadding="5" border="1"  width="100%">
                    		<tr style="font-size:12px; font-family:Tahoma, Geneva, sans-serif">
							  <td align="center" width="33%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
							  <td align="center" width="33%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
							  <td align="center" width="33%" style="border-top:0"><br/><br/><br/><br/><br/><br/><br/></td>
							</tr>
		</table>
		<script>
		window.print() 
		</script>
