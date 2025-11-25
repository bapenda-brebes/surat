<!DOCTYPE html>
<html>
<head>
</head>
<body class="skin-blue sidebar-mini">
<?php
$kode=$_POST['kode'];
$tahun=$_POST['tahun'];
//print_r($_POST);
	//$cari_usul=mysql_fetch_array(mysql_query("select * from eps_usulijinbelajar where kdusul='".$_GET['kdusul']."'"));
	//$cari_lokasi=mysql_fetch_array(mysql_query("select * from aksesskpd where kode_user='$cari_usul[kode_user]'"));
	//$cari_lokasi2=mysql_fetch_array(mysql_query("select * from eps_tablok where KD='$cari_lokasi[kdlokasi]'"));
	//$cari_lokasi3=mysql_fetch_array(mysql_query("select * from users where kode_user='$kode_user'"));
	//$eps_ijinbelajar=mysql_fetch_array(mysql_query("select * from eps_ijinbelajar where kdusul='".$_GET['kdusul']."'"));
	//$kd2=substr($cari_usul['kdlokasi'],0,2);
	//$kd3=substr($cari_lokasi3['username'],0,3);
	//$filter=$cari_usul['gol'];
//$tglsk=$_POST['tglsk'];
//$tgl=substr($cari_usul['tglsk'],8,2);//2015-10-10
//$bln=substr($cari_usul['tglsk'],5,2);
//$thn=substr($cari_usul['tglsk'],0,4);
//$tglsk2 = $tgl."-".$bln."-".$thn;	
?>
<!-- Modal Tambah -->
<div class="modal fade" id="tambah2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Cetak Nominatif</h4>
            </div>
            <!-- Form inside modal -->
            <form  class="form-horizontal" name="f1" method="post" action="nominatifijinbelajar.php" target="_blank">
            <input type="hidden" name="kdusul" value="<?php echo $_GET['kdusul'];?>" />
                <div class="modal-body with-padding">
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label>Tanggal SK</label>
                            <input type="text" name="tglsk" class="form-control" id="reservation2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask value="<?php echo tgl_indonesia2($eps_ijinbelajar['tglsk']);?>"/>
                        </div>
                    </div>  
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Cetak Petikan</h4>
            </div>
            <!-- Form inside modal -->
            <form  class="form-horizontal" name="f1" method="post" action="petikanijinbelajardraft.php" target="_blank">
            <input type="hidden" name="kdusul" value="<?php echo $_GET['kdusul'];?>" />
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /form modal -->
<?PHP
if(isset($_POST['tahun'])){
	$tahun_surat_masuk=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_surat_masuk=$_GET['tahun'];
}
?>
              <div class="box box-solid box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-envelope-o"></i> Data Surat Masuk Tahun <?php echo $tahun_surat_masuk;?></h3>
                    <div class="box-tools pull-right">
                        <a href="?modul=arsip&file=tahun2"><button type="button" title="Back" class="btn btn-primary"><i class="fa fa-mail-reply"></i></button></a>
                    </div>    
                </div><!-- /.box-header -->
                <div class="box-body">
					<table id="example2" class="table table-striped table-bordered" cellspacing="0" width="100%">
                         <thead>
                          <tr style="font-size:12px">
                            <th><center>No Agenda</center></th>
                            <th><center>Jenis Surat</center></th>
                            <th><center>Tahun</center></th>
                            <th><center>Nomor Surat</center></th>
                            <th><center>Tanggal Surat</center></th>
                            <th><center>Perihal</center></th>
                            <th><center>Surat Dari</center></th>
                            <th><center>Diteruskan Kepada</center></th>
                            <th><center>Scan Surat</center></th>
                            <th><center>Edit</center></th>
                            <th><center>Cetak</center></th>
                           </tr> 
                          </thead>
								<?php
                                //$no=$no+1;
                                $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat order by id desc");
                                while($baris_data=mysqli_fetch_array($hasil)){
                                    $cek_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$baris_data['kode']."'"));
                                    $cek_skpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_skpd where kodeskpd='".$baris_data['kodeskpd']."'"));
                                    $cek_pejabat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$baris_data['kode_kasi']."'"));
                                    ?>        
                                    <tr style="font-size:12px">
                                        <td align="center"><?php echo $baris_data['no_agenda'];?></td>
                                        <td><?php echo $cek_jenis['jenis'];?></td>
                                        <td><?php echo $baris_data['tahun'];?></td>
                                        <td><?php echo $baris_data['nosurat'];?></td>
                                        <td><?php echo tgl_indonesia2($baris_data['tglsurat']);?></td>
                                        <td><?php echo $baris_data['perihal'];?></td>
                                        <td><?php echo $cek_skpd['skpd'];?></td>
                                        <td><?php echo $cek_pejabat['kasi'];?></td>
                                		<td><a href="<?php echo $baris_data['gambar_user'];?>" target="_blank" title="Download File"><?php echo substr($baris_data['gambar_user'],9,50);?></a></td>
                                        <td><center><a href="?modul=arsip&file=editsuratmasuk&id=<?php echo $baris_data['id'];?>&tahun=<?php echo $baris_data['tahun'];?>"><button class="btn btn-xs btn-success" type="button"  title="Edit"><i class="fa fa-pencil"></i></button></a></center></td>  
                                        <td><center><button class="btn btn-xs btn-primary" type="button"  title="Cetak Disposisi" data-toggle="modal" data-target="#<?php echo $baris_data['id'];?>A"><i class="glyphicon glyphicon-print"></i></button>
                                        <button class="btn btn-xs btn-danger" type="button"  title="Cetak Kartu Kendali Masuk" data-toggle="modal" data-target="#<?php echo $baris_data['id'];?>"><i class="glyphicon glyphicon-print"></i></button></center></td>
                                    <div class="modal fade" id="<?php echo $baris_data['id'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                    </button>
                                                    <?php
				                                    $ceksemua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat where id='".$baris_data['id']."'"));
				                                    $ceksemua2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$ceksemua['kode']."'"));
													?>
                                                    Anda Yakin Mau Cetak <font color="#FF0000">Kartu Kendali Surat Masuk ?</font><br /><br />
                                                    Dengan Nomor Agenda : <?php echo $ceksemua['no_agenda'];?><br />
                                                    Jenis Surat : <?php echo $ceksemua2['jenis'];?><br />
                                                    Tahun : <?php echo $ceksemua['tahun'];?>                                                    
                                                </div>
                                                <form  class="form-horizontal" name="f1" method="post" action="cetakkartukendali.php" target="_blank">
                                                <input type="hidden" name="id" value="<?php echo $baris_data['id'];?>"/>
                                                <div class="modal-footer">
                                                      <button type="submit" class="btn btn-success">OK</button>
                                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>                              
                                    <div class="modal fade" id="<?php echo $baris_data['id'];?>A" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                                    </button>
                                                    <?php
				                                    $ceksemua=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_surat where id='".$baris_data['id']."'"));
				                                    $ceksemua2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_jenis where kode='".$ceksemua['kode']."'"));
													?>
                                                    Anda Yakin Mau Cetak Surat Masuk <font color="#0000FF">Lembar Disposisi ?</font><br /><br />
                                                    Dengan Nomor Agenda : <?php echo $ceksemua['no_agenda'];?><br />
                                                    Jenis Surat : <?php echo $ceksemua2['jenis'];?><br />
                                                    Tahun : <?php echo $ceksemua['tahun'];?>                                                    
                                                </div>
                                                <form  class="form-horizontal" name="f1" method="post" action="cetakdisposisi.php" target="_blank">
                                                <input type="hidden" name="id" value="<?php echo $baris_data['id'];?>"/>
                                                <div class="modal-footer">
                                                      <button type="submit" class="btn btn-success">OK</button>
                                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>                              
                                    </tr>
                                    <?php
                                    } 
                                    ?>
                	</table>
				</div>
			</div>                
        <div class="modal fade" id="simpannm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Anda Yakin Mau Simpan Nomor Ijin Belajar ?
                    </div>
                    <div class="modal-footer">
                          <button type="submit" class="btn btn-success">OK</button>
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>                              
        <!--modal hapus-->
        <div class="modal fade" id="<?php echo $baris_data['kdusul'];?><?php echo $baris_data['b_02'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Hapus Data
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="./?modul=sib&file=hapusijinbelajar">
                    <input type="hidden" value="<?php echo $baris_data['b_02'];?>" name="nip">
                    <input type="hidden" value="<?php echo $_GET['kdusul'];?>" name="kdusul">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
                                Anda Yakin Hapus NIP  
                            </div>                                  
                            <div class="col-sm-8">
                            	<?php echo $baris_data['b_02'];?>
							</div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                                Atas Nama PNS 
                            </div>    
                            <div class="col-sm-8">
								<?php echo $baris_data['b_03'];?>
                            </div>                                  
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Yes</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
					</form>
				</div>
			</div>
		</div> 
</body>
</html>
