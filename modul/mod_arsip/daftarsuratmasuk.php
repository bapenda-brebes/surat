<?PHP
if(isset($_POST['tahun'])){
	$tahun_surat_masuk=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun_surat_masuk=$_GET['tahun'];
}
?>
<!DOCTYPE html>
<html>
<head>
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
					"bServerSide": true,
					"bJQueryUI": false,
					"responsive": true,
					"sAjaxSource": "modul/mod_arsip/serverSidesuratmasuk.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $tahun_surat_masuk ;?>" },
								{ "name": "sql", "value": "SELECT [nourut], [varCode], [varLocation]" }
								);
					
								$.ajax( {"dataType": 'json',
									 "type": "POST",
									 "url": sSource,
									 "data": aoData,
									 "success": fnCallback} );
						},
					"columnDefs": [
					{ "orderable": true, "targets": 0, "searchable": true },
					{ "orderable": true, "targets": 1, "searchable": true },
					{ "orderable": true, "targets": 2, "searchable": true },
					{ "orderable": true, "targets": 3, "searchable": true },
					{ "orderable": true, "targets": 4, "searchable": true },
					{ "orderable": true, "targets": 5, "searchable": true },
					{ "orderable": true, "targets": 6, "searchable": true },
					{ "orderable": true, "targets": 7, "searchable": true },
					{ "orderable": true, "targets": 8, "searchable": true },
					{ "orderable": false, "targets": 9, "searchable": false },
					{ "orderable": false, "targets": 10, "searchable": false },
					{ "orderable": false, "targets": 11, "searchable": false }
					]
				} );
				
				$('#example').removeClass( 'display' ).addClass('table table-striped table-bordered');
				$('#example tfoot th').each( function () {
					
					//Agar kolom Action Tidak Ada Tombol Pencarian
					if( $(this).text() != "Action" ){
						var title = $('#example thead th').eq( $(this).index() ).text();
						$(this).html( '<input type="text" placeholder="Search '+title+'" class="form-control" />' );
					}
				} );
				
				// Untuk Pencarian, di kolom paling bawah
				/*dTable.columns().every( function () {
					var that = this;
					
					$( 'input', this.footer() ).on( 'keyup change', function () {
						that
						.search( this.value )
						.draw();
					} );
				} );*/
			} );
			
			
		</script>
    <style>
	  .loading-circle {
	  display:    none;
	  position:   fixed;
	  z-index:    10000;
	  top:        0;
	  left:       0;
	  height:     100%;
	  width:      100%;
	  background: rgba( 255, 255, 255, .4 ) 
				  url('img/loading.gif') 
				  50% 50% 
				  no-repeat;
	  }
  	</style>
</head>
<body class="skin-blue sidebar-mini">
<?php
//$kode=$_POST['kode'];
//$tahun=$_POST['tahun'];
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
              <div class="box box-solid box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-envelope-o"></i> Data Surat Masuk Tahun <?php echo $tahun_surat_masuk;?></h3>
                    <div class="box-tools pull-right">
                        <a href="?modul=arsip&file=tahun2"><button type="button" title="Back" class="btn btn-primary"><i class="fa fa-mail-reply"></i></button></a>
                    </div>    
                </div><!-- /.box-header -->
                <div class="box-body">
					<table id="example" border="1" class="table table-striped table-bordered" cellspacing="0" width="100%">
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
                            <th><center></center></th>
                            <th><center></center></th>
                            <th><center></center></th>
                           </tr> 
						</thead>
						<tbody>
						</tbody>
						<!--<tfoot>
							<th>Userid</th>
							<th>Real Name</th>
							<th>NPM</th>
							<th>KELAS</th>
					        <th style="width:100px;">Action</th>
						</tfoot>-->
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
