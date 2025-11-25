        <div class="box box-solid box-default">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-envelope"></i> Rekap Surat Keluar</h3>
          </div><br/><!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" role="form" method="post" action="cetakrekap2.php" target="_blank"/>
                  <div class="box-body">
                    <div class="form-group">
                      <label for="inputPassword3" class="col-sm-2 control-label">Tanggal Surat</label>
                      <div class="col-sm-2">
		                 <input type="text" name="tglsurat" class="form-control" id="reservation2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
                      </div>
                      <label for="inputPassword3" class="col-sm-2 control-label">Sampai Dengan</label>
                      <div class="col-sm-2">
		                 <input type="text" name="tglsurat2" class="form-control" id="reservation3" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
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
