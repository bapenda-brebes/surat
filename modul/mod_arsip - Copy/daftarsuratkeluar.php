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
					"sAjaxSource": "modul/mod_arsip/serverSidesuratkeluar.php", // Load Data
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
					{ "orderable": false, "targets": 9, "searchable": false }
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
<!-- /form modal -->
              <div class="box box-solid box-primary">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-envelope-o"></i> Data Surat Keluar Tahun <?php echo $tahun_surat_masuk;?></h3>
                    <div class="box-tools pull-right">
                        <a href="?modul=arsip&file=tahun4"><button type="button" title="Back" class="btn btn-primary"><i class="fa fa-mail-reply"></i></button></a>
                    </div>    
                </div><!-- /.box-header -->
                <div class="box-body">
					<table id="example" border="1" class="table table-striped table-bordered" cellspacing="0" width="100%">
                         <thead>
                          <tr style="font-size:12px">
                            <th><center>Kepada</center></th>
                            <th><center>No Agenda</center></th>
                            <th><center>Jenis Surat</center></th>
                            <th><center>Tahun</center></th>
                            <th><center>Nomor Surat</center></th>
                            <th><center>Tanggal Surat</center></th>
                            <th><center>Perihal</center></th>
                            <th><center>Lampiran</center></th>
                            <th><center>Pengolah</center></th>
                            <th><center>Scan Surat</center></th>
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
</body>
</html>
