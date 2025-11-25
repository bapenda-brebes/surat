<script>
function pastikan(text){
	//include ('../../cadangan_restore')
	confirm('Apakah Anda yakin data sudah benar ?')
}
</script>                   
<?php
	$hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi order by kode_kasi asc");
?>
        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="glyphicon glyphicon-user"></i> Daftar Nama Bidang</h3>
          </div><!-- /.box-header -->
		    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
             <thead>
              <tr style="font-size:12px">
                <td align="center" width="3%">Nomor</td>
                <td align="center">Nama Bidang</td>
                <td align="center" width="15%" colspan="2"><a href="?modul=arsip&file=bidang"><button type="button" title="Back" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> Tambah</button></a></td>
               </tr> 
              </thead>
              <?php
			  $no=1;
                  while($baris_data=mysqli_fetch_array($hasil)){
                    $hapus=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi"));
              ?>		  
              <form enctype="multipart/form-data" class="form-horizontal" method="post" action="#"/>
              <input type="hidden" name="kode_kasi" value="<?php echo $baris_data['kode_kasi'];?>"/>
                  <tr style="font-size:12px">
                    <td align="center"><?php echo $no;?></td>
                    <td><?php echo $baris_data['kasi'];?></td>
                    <td align="center"><a href="?modul=arsip&file=bidang&kode_kasi=<?php echo $baris_data['kode_kasi'];?>"><button name="edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i> Edit</button></a></td>
                    <td><center><a data-toggle="modal" data-target="#<?php echo $hapus['kode_kasi'];?>"><button type="button" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i> Hapus</button></a></center></td>
                  </tr>
			  </form>   
              <?php $no++;} ?>
            </table>	
        </div>    

<?php
if(isset($_POST['kode_kasi'])){
$hasil21=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$_POST['kode_kasi']."'")); ?>
              <!-- Horizontal Form -->
              <div class="box box-solid box-info">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Nama Bidang</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form enctype="multipart/form-data" class="form-horizontal" method="post" action="?modul=arsip&file=kasiupdate"/>
                <input type="hidden" name="kode_kasi" value="<?php echo $hasil21['kode_kasi'];?>"/>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputEmail3" class="col-sm-3 control-label">Nama Bidang</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="kasi" auotocomplete="off" autofocus autocomplete="off" value="<?php echo $hasil21['kasi'];?>">
                      </div>
                    </div>
                  </div><!-- /.box-body -->

                  <div class="box-footer">
                    <div class="form-actions text-right">
                      <button type="submit" class="btn btn-flat btn-success pull-right"><i class="glyphicon glyphicon-floppy-save"></i> Update</button>
                    </div>
                  </div><!-- /.box-footer -->
                </form>
<?php } else { ?>
              <!-- Horizontal Form -->
              <div class="box box-solid box-info">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-plus"></i> Tambah Nama Bidang</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form enctype="multipart/form-data" class="form-horizontal" method="post" action="?modul=arsip&file=simpankasi"/>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputEmail3" class="col-sm-3 control-label">Nama Bidang</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="kasi" auotocomplete="off" autofocus autocomplete="off"/>
                      </div>
                    </div>
                  </div><!-- /.box-body -->

                  <div class="box-footer">
                    <div class="form-actions text-right">
                      <button type="submit" name="tambah" class="btn btn-flat btn-success pull-right"><i class="glyphicon glyphicon-floppy-save"></i> Simpan</button>
                    </div>
                  </div><!-- /.box-footer -->
                </form>
<?php } ?>

        <!--modal hapus-->
<?php
    $hapus2=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='".$_POST['kode_kasi']."'");
	while($baris_data2=mysqli_fetch_array($hapus2)){ ?>	         
        <div class="modal fade" id="<?php echo $hapus['kode_kasi'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        Hapus Data
                    </div>
                    <!-- Form inside modal -->
                    <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=berkala&file=berkalahapusgol1">
                    <input type="type" value="<?php echo $baris_data2['kode_kasi'];?>" name="nip">
                    <input type="hidden" value="<?php echo $_GET['kdusul'];?>" name="kdusul">
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
                                Anda Yakin Hapus Nama  
                            </div>                                  
                            <div class="col-sm-8">
                            	<?php echo $baris_data['kasi'];?>
							</div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                            	<?PHP $cek_nama=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM eps_mastfip where B_02='".$baris_data['B_02']."'")); ?>
                                Atas Nama PNS 
                            </div>    
                            <div class="col-sm-8">
								<?php echo $cek_nama['B_03'];?>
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
<?php } ?>        
        <script type="text/javascript"> 
            function kosong(){  
                $("#loading").html('loading...');  
                $.post("modul/mod_berkala/alamatsave.php", $("form").serialize(), function(hasil){  
                    $("#loading").html(hasil);
                    //$('form input[type="text"],form select,form textarea').val('');//kosongkan form
                    //loadData(); //optional, untuk langsung menampilkan data
                });  
            }  
        </script>        