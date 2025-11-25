        <div class="box box-solid box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-envelope"></i> Input Surat Masuk</h3>
          </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="?modul=arsip&file=inputsuratmasuk">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputEmail3" class="col-sm-2 control-label">Jenis Surat</label>
                      <div class="col-sm-2">
                          <select data-placeholder="Pilih Jenis Surat ..." class="form-control select2" name="kode" style="width:100%">
                            <?php
                                $jenis=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_jenis order by kode");
                                while($array_jenis=mysqli_fetch_array($jenis)){
                                  echo "<option value=\"$array_jenis[kode]\">$array_jenis[jenis]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Tahun</label>
                      <div class="col-sm-2">
                          <select data-placeholder="Pilih Tahun ..." class="form-control select2" name="tahun" style="width:100%">
                            <?php
                                $tahun=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_tahun order by tahun");
                                while($array_tahun=mysqli_fetch_array($tahun)){
                                  echo "<option value=\"$array_tahun[tahun]\">$array_tahun[tahun]</option>\n";
                                }
                            ?>
                        </select>
                      </div>
                    </div>
                  </div><!-- /.box-body -->
                  <div class="box-footer">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label"></label>
        	              <div class="col-sm-2">
    	    	              <button type="submit" class="btn btn-flat btn-success pull-left">Selanjutnya <i class="fa fa-paper-plane"></i></button> 
						  </div>
                    </div>       	
                  </div><!-- /.box-footer -->
                </form>
         </div><!-- /.box -->
