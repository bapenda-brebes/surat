<?php
//print_r($_GET);
if(isset($_POST['kode_user'])){
	$input=mysqli_query($GLOBALS["___mysqli_ston"], "update users set alamat='" . $_POST['alamat'] . "', kdpos='" . $_POST['kdpos'] . "', nama_ttd='" . $_POST['namattd'] . "', nip='" . $_POST['nip'] . "', pangkat='" . $_POST['pangkat'] . "', kode='" . $_POST['jabatan'] . "', an='" . $_POST['an'] . "' where kode_user='" . $_SESSION['kode_user'] . "'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));

	/*echo "<script>alert(\"Data Berhasil Diupdate\")</script>";
	//echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=?modul=berkala&file=alamat\">");*/
?>
    <div class="col-md-12">
        <div id="close">
        <br>
        <div class="alert alert-success alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>	<i class="icon fa fa-check"></i> Sukses.</h4>
          <strong>Data Alamat Berhasil Diperbaharui .... !</strong>
        </div>
        </div>
        <script type="text/javascript">
			$("#close").delay(2000).fadeOut();
        </script>
	</div>
<?PHP } if(isset($_POST['nama-jabatan'])){
	$jml_jabatan=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tabpjb WHERE NAMA ='" . $_POST['nama-jabatan'] . "'"));
	if($jml_jabatan>0){
		?>
    <div class="col-md-12">    
        <div id="close">
        <br>
        <div class="alert alert-danger alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>	<i class="icon fa fa-remove"></i> Perhatian.</h4>
          <strong>Nama Jabatan Sudah Ada !</strong>
        </div>
        </div>
        <script type="text/javascript">
			$("#close").delay(2000).fadeOut();
        </script>
	</div>        
        <?PHP
	}else{
		mysqli_query($GLOBALS["___mysqli_ston"], "insert into eps_tabpjb set KODE='', NAMA='" . strtoupper($_POST['nama-jabatan']) . "'");
		?>
    <div class="col-md-12">    
        <div id="close">
        <br>
        <div class="alert alert-success alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>	<i class="icon fa fa-check"></i> Sukses.</h4>
          <strong>Nama Jabatan Berhasil Ditambah .... !</strong>
        </div>
        </div>
        <script type="text/javascript">
			$("#close").delay(2000).fadeOut();
        </script>
	</div>
        <?PHP
	}
}
$alamat=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM users where kode_user='".$_SESSION['kode_user']."'"));
?>
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                  <li class="active"><a href="#activity" data-toggle="tab">Tambah SKPD</a></li>
                  <li><a href="#settings" data-toggle="tab">Tambah Nama Jabatan</a></li>
                  <li class="pull-right header"><font face="Tahoma, Geneva, sans-serif" size="-1"><i class="fa fa-phone"></i> Data Alamat SKPD</font></li>
                </ul>
                <div class="box box-primary">
                </div>  
                <div class="tab-content">
                  <div class="tab-pane" id="activity">
						<form  class="form-horizontal" name="postform" id="modal" method="post">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"> Nama Jabatan Kepala</label>
                                    <div class="col-sm-10">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <input type="text" name="nama-jabatan" class="form-control" required="required" autocomplete="off" style="text-transform:uppercase">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer">
                                        <div class="col-sm-9">
		                                    <button type="submit" class="btn bg-olive btn-flat margin"><i class="fa fa-floppy-o"></i> Simpan</button>
        		                        </div>
								</div>
                		</form>
                  </div><!-- /.tab-pane -->
                </div><!-- /.tab-content -->
              </div><!-- /.nav-tabs-custom -->
            </div><!-- /.col -->


        <div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                </button>
                                <h4 class="modal-title" id="myModalLabel2">Tambah Nama Jabatan</h4>
                            </div>
						<!-- Form inside modal -->
						<form  class="form-horizontal" name="postform" id="modal" method="post">
                        	<div class="panel-body">
								<div class="form-group">
										<div class="col-sm-12">
											<label>Nama Jabatan</label>
											<textarea rows="2" name="nama-jabatan" class="form-control" placeholder="Nama Jabatan" required autofocus></textarea>
										</div>
								</div>
							</div>                                
                                <div class="modal-footer">
                                            <button type="submit" class="btn bg-olive btn-flat margin"><i class="fa fa-floppy-o"></i> Simpan</button>
                                </div>
						</form>
                </div>
            </div>
        </div>            
			<!-- /form modal -->
        <div id="loading"></div>  
        <script type="text/javascript"> 
            function simpanPegawai(){  
                $("#loading").html('loading...');  
                $.post("modul/mod_berkala/simpan_jabatan.php", $("form").serialize(), function(hasil){  
                    $("#loading").html(hasil);
                    $('form input[type="text"],form select,form textarea').val('');//kosongkan form
                    loadData(); //optional, untuk langsung menampilkan data
                });  
            }  
        </script>    
        <div id="loading"></div>  
        <script type="text/javascript"> 
            function simpanalamat(){  
                $("#loading").html('loading...');  
                $.post("modul/mod_berkala/alamatsave.php", $("form").serialize(), function(hasil){  
                    $("#loading").html(hasil);
                    //$('form input[type="text"],form select,form textarea').val('');//kosongkan form
                    //loadData(); //optional, untuk langsung menampilkan data
                });  
            }  
        </script>        