        <div class="col-md-1"></div>
            <div class="col-md-10">
                <div class="box-header with-border">
                  <center><h3 class="box-title">REKAP SURAT KELUAR</h3><br />
                  <font size="+1">Kantor Data Kearsipan dan Perpustakaan Kabupaten Brebes</font><br />                  
                </div><!-- /.box-header -->
              <!-- Horizontal Form -->
              <div class="box box-solid box-warning">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-envelope-o"></i> Rekap Surat Keluar</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="cetakrekap2.php" target="_blank"/>
                  <div class="box-body">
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
                      <div class="box-body" style="background-color:#ccccff">
                              <div class="form-actions text-right">
                                <button type="submit" class="btn btn-flat btn-success pull-right"><i class="fa fa-print"></i> Cetak Rekap</button>
                              </div>
                      </div>          
                  </div><!-- /.box-footer -->
                </form>
              </div><!-- /.box -->
        <div class="col-md-1"></div>
