<?php
//print_r($_SESSION['kode_user']);
//$kode_user=$_SESSION['kode_user'];
//echo $kode_user;
?>
<HTML>
	<HEAD>
		
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #Example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example').DataTable( {
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
					"bServerSide": true,
					"searching":false,
					"bJQueryUI": false,
					"responsive": true,
					"sAjaxSource": "modul/mod_arsip/serverSidetahun2.php", // Load Data
					"sServerMethod": "POST",
					"columnDefs": [
					{ "orderable": true, "targets": 0, "searchable": true },
					{ "orderable": true, "targets": 1, "searchable": true },
					{ "orderable": true, "targets": 2, "searchable": true },
					{ "orderable": true, "targets": 3, "searchable": true }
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
	</HEAD>
	<BODY>
              <div class="box box-solid box-success">
                <div class="box-header">
                  <h3 class="box-title"><i class="fa fa-calendar"></i> Nomor Awal Tahun Surat Keluar</h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Tahun</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th><center>Nomor</center></th>
								<th><center>Tahun</center></th>
								<th><center>Nomor Awal Surat</center></th>
						        <th style="width:100px;"><center>Action</center></th>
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
		<!-- Modal Popup -->
        <div class="modal fade" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Tambah Tahun</h4>
					</div>
					<div class="modal-body">
						
						<div class="alert alert-danger" role="alert" id="removeWarning">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="sr-only">Error:</span>
							Anda yakin ingin menghapus Tahun ini .. ?
						</div>
						<br>
						<form class="form-horizontal" id="formUser">
							
							<input type="hidden" class="form-control" id="notahun" name="notahun">
							<input type="hidden" class="form-control" id="type" name="type">
							
							<div class="form-group">
								<label for="perihal" class="col-sm-4 control-label">Tahun</label>
								<div class="col-sm-8">
									<textarea type="text" class="form-control" id="tahun" name="tahun" ></textarea>
								</div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-4 control-label">Awal Nomor Tahun</label>
								<div class="col-sm-8">
									<textarea type="text" class="form-control" id="mulaino" name="mulaino" ></textarea>
								</div>
							</div>
						</form>
						
					</div>
					<div class="modal-footer">
						<button type="button" onClick="submitUser()" class="btn btn-flat btn-success" data-dismiss="modal">Ya</button>
						<button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>
		<script>
		
		    //Tampilkan Modal 
			function showModals( notahun )
			{
				waitingDialog.show();
				clearModals();
				
				// Untuk Eksekusi Data Yang Ingin di Edit atau Di Hapus 
				if( notahun )
				{
					$.ajax({
						type: "POST",
						url: "modul/mod_arsip/crudtahun2.php",
						dataType: 'json',
						data: {notahun:notahun, type:"get"},
						success: function(res) {
							waitingDialog.hide();
							setModalData( res );
						}
					});
				}
				// Untuk Tambahkan Data
				else
				{
					$("#myModals").modal("show");
					$("#myModalLabel").html("Tambah Tahun");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html("Edit Data");
				$("#notahun").val(data.notahun);
				$("#type").val("edit");
				$("#tahun").val(data.tahun);
				$("#mulaino").val(data.mulaino);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_arsip/crudtahun2.php",
					dataType: 'json',
					data: formData,
					success: function(data) {
						dTable.ajax.reload(); // Untuk Reload Tables secara otomatis
						waitingDialog.hide();	
						//alert('masuk');
					}
				});
			}
			
			//Hapus Data
			function deleteUser( notahun )
			{
				waitingDialog.show();
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_arsip/crudtahun2.php",
					dataType: 'json',
					data: {notahun:notahun,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#notahun").val(data.notahun);
						$("#tahun").val(data.tahun).attr("disabled","true");
						$("#mulaino").val(data.mulaino).attr("disabled","true");
						$("#type").val("delete");
						$("#myModals").modal("show");
						waitingDialog.hide();			
					}
				});
			}
			
			//Clear Modal atau menutup modal supaya tidak terjadi duplikat modal
			function clearModals()
			{
				$("#removeWarning").hide();
				$("#tahun").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#mulaino").val("").removeAttr( "disabled" );
			}
			
		</script>
        <div class="loading-circle">
            <!-- Place at bottom of page -->
        </div>
        <script>
            $(document).on({
                ajaxStart : function() {
                    //$body.addClass("loading");    
                    timeOut = setTimeout(function() {
                        $('.loading-circle').fadeIn();
                    }, 200); // Waits for half a second before fading .modal in
                },
                ajaxStop : function() {
                    //$body.removeClass("loading"); 
                    clearTimeout(timeOut); // Cancels if request finished < .5 seconds
                    $('.loading-circle').fadeOut();
                },
    
            });
        </script>

	</BODY>
</HTML>