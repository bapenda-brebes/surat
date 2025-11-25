<?php
require_once'../../koneksi.php';
//print_r($_POST['nip']);
$carinama=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM eps_mastfip where B_02='".$_POST['nip']."'"));
//$arraycari=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM eps_mastfip where B_02='".$_GET['nip']."'"));
	$a_01=$carinama['A_01'];
	$a_02=$carinama['A_02'];
	$a_03=$carinama['A_03'];
	$a_04=$carinama['A_04'];
	$gab=$a_01.$a_02.$a_03.$a_04;
	$arraycarilokasi=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM eps_tablokb where KOLOK='".$gab."'"));
//echo $carinama['B_03'];
?>
<HTML>
	<HEAD>
		
		<script type="text/javascript" language="javascript" >
			
			var dTable;
			// #Example adalah id pada table
			$(document).ready(function() {
				dTable = $('#example1').DataTable( {
					//"scrollY" : true,
					//"scrollX" : true,
					//"ordering": false,
          			//"info": false,
					//"searching": false,
					"bLengthChange": false,
					"bProcessing": true,
					"oLanguage": {
						"sProcessing": "<img src='img/loading.gif'>"
					},
					"bServerSide": true,
					"bJQueryUI": false,
					"responsive": true,
					"sAjaxSource": "modul/mod_file/s_pns.php", // Load Data
					"sServerMethod": "POST",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
							aoData.push(
								{ "name": "table", "value": "<?php echo $_POST['nip'] ;?>" }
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
					{ "orderable": false, "targets": 4, "searchable": false }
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

              <div class="box box-solid box-info">
                <div class="box-header">
                  <h3 class="box-title"><i class="glyphicon glyphicon-th-list"></i> Data File Scan An. <?php echo $carinama['B_03'];?></h3>
                    <div class="box-tools pull-right">
                        <button onClick="showModals()" class="btn btn-flat btn-default"><i class="fa fa-plus"></i> Dokumen</button>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body">
				    <table id="example1" class="table table-striped table-bordered" cellspacing="0" width="100%" style="background-color:#00F">
						<thead>
							<tr>
								<th style="color:#FFF"><center>No</center></th>
								<th style="color:#FFF"><center>Nama File</center></th>
								<th style="color:#FFF"><center>Type</center></th>
								<th style="color:#FFF"><center>Size</center></th>
						        <th style="width:100px; color:#FFF"><center>Action</center></th>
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


		<!-- Modal Tambah Rincian -->
        <div class="modal" id="myModals" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel">Dokumen</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" id="formUser8">                    
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">File</label>
								<div class="col-sm-9">
									<input type="hidden" id="nip" name="nip" class="form-control" value="<?php echo $_POST['nip'];?>"/>
									<input type="file" id="file" name="file" class="form-control"/>
								</div>
                            </div>    
							<div class="form-group">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8" id="hasil">
                                  <center><div class="form-group" id="tampil"></div></center>
                                </div>
                                <div class="col-sm-2"></div>
							</div>
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Nama File</label>
								<div class="col-sm-9">
									<input type="text" id="namafile" name="namafile" class="form-control" autocomplete="off"/>
								</div>
							</div>
						</form>						
					</div>
					<div class="modal-footer">
						<button type="button" id="simpan" name="simpan" class="btn btn-flat btn-success" data-dismiss="modal">Simpan</button>
						<button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Modal Hapus -->
        <div class="modal" id="myModalsDelete" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title" id="myModalLabel8">Hapus Dokumen</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" id="formUser8">                    
							<div class="form-group">
								<label for="perihal" class="col-sm-3 control-label">Nama File</label>
								<div class="col-sm-9">
									<input type="hidden" id="nourut" name="nourut" class="form-control"/>
									<input type="text" id="namafile2" name="namafile2" class="form-control"/>
								</div>
							</div>
						</form>						
					</div>
					<div class="modal-footer">
						<button type="button" id="delete" name="delete" class="btn btn-flat btn-danger" data-dismiss="modal">Hapus</button>
						<button type="button" class="btn btn-flat btn-success" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Modal Hapus -->
        <div class="modal" id="myModalstampil" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabeltampil">View Dokumen</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" id="formUser8">                    
							<input type="hidden" id="nourut2" name="nourut2" class="form-control"/>                        
							<div class="form-group" id="view">
							</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-flat btn-success" id="tutup" name="tutup" data-dismiss="modal">Close</button>
                            </div>
						</form>						
					</div>
				</div>
			</div>
		</div>


<script type="text/javascript">
			//$(document).ready(function() {
				//$("#file").val("").attr( "disabled", "true" );
			//});

	    //$("#cek").click(function(){  
		  //if($("#cek").is(":checked"))
		  //{  
			  //$("#file").val("").removeAttr( "disabled" );
		  //}else{
			  //$("#file").val("").attr("disabled","true");	
		  //}
		//});

        function readURL(input){
	        if(input.files && input.files[0]){
    		    var reader = new FileReader();
       			reader.onload = function(e){
				$("#tampil").append("<center><embed src='"+e.target.result+"' width='450' height='300'></embed>"); 
        		//$('#tampil').attr('src', e.target.result);
				}
        			reader.readAsDataURL(input.files[0]);
			}
        }
        $("#file").change(function(){
        	readURL(this);
        	$('#hasil').show();
		});
		

		    //Tampilkan Modal 
		function showModals(){
			waitingDialog.show();
			clearModals();
			$("#myModals").modal("show");
			$("#myModalLabel").html("Tambah Dokumen");
			waitingDialog.hide();
		}
			
	    $("#simpan").click(function(){  
		  var dataform = new FormData();
		  var nip	= $("#nip").val();
		  var files = $('#file')[0].files[0];
		  var namafile	= $("#namafile").val();
		  dataform.append('file',files);
		  dataform.append('namafile',namafile);
		  dataform.append('nip',nip);

		  waitingDialog.show();
		  //alert(nip2);
		  //alert(namafile);
		  $.ajax({
				url: "crudpns.php",
				type: 'post',
				data: dataform,
				contentType: false,
				processData: false,
				success: function(response){
					dTable.ajax.reload(); // Untuk Reload Tables secara otomatis
					waitingDialog.hide();
				}
		  });
		});
	  
			

//tampil Data
			function tampilDokumen(nourut, nip, namafile, bentuk)
			{
				var gambar= 'file_scan/'+nip+'/'+namafile+'.'+bentuk+'';
				  $("#myModalLabeltampil").html("View Dokumen : "+namafile+"."+bentuk);
				  $("#nourut2").val(nourut); 
				  $("#view").append("<center><embed src='"+gambar+"' width='550' height='400'></embed>"); 
				  $("#myModalstampil").modal("show");
			}


			$("#tutup").click(function(){  
        	  $("#view").html("").removeAttr("disabled");
			  waitingDialog.show();			  
			  dTable.ajax.reload(); // Untuk Reload Tables secara otomatis
			  waitingDialog.hide();
			  
			});


			function deleteDokumen(nourut, namafile, bentuk)
			{
				waitingDialog.show();
				clearModals2();
				//showModals();
				  $("#myModalsDelete").modal("show");
				  $("#myModalLabel8").html("Hapus Dokumen : "+namafile+"."+bentuk);
				  $("#nourut").val(nourut); 
				  $("#namafile2").val(namafile+"."+bentuk); 
				  waitingDialog.hide();
			}

	    $("#delete").click(function(){  
		  //var dataform = new FormData();
		  //var files = $('#file')[0].files[0];
		  var nourut	= $("#nourut").val();
		  var namafile	= $("#namafile2").val();
		  //var jenkel	= $("#jenkel").val();

		  waitingDialog.show();
		  //alert(nama2);
				$.ajax({
					url: "deletedokumen.php",
					data : "nourut="+nourut,
					cache: false,
					success: function(msg){
					dTable.ajax.reload(); // Untuk Reload Tables secara otomatis
					waitingDialog.hide();
					}
				});
		});

		function clearModals2()
		{
			$("#removeWarning").hide();
			$("#nourut").val("").removeAttr( "disabled" );
			$("#namafile2").val("").removeAttr( "disabled" );
			//$("#type").val("");
		}
			
//edit
			function editSiswa(nourut, nisn, nama, tlahir, tgllahir, asalsekolah, alamat, kd_posisi, kd_kelas, jenkel, foto)
			{
				waitingDialog.show();
				clearModals();
				//showModals();
				  $("#myModals").modal("show");
				  $("#myModalLabel").html("Edit Siswa Baru : "+nama);
				  $("#nourut").val(nourut); 
				  $("#nisn").val(nisn); 
				  $("#nama").val(nama); 
				  $("#tlahir").val(tlahir); 
					var tahun=tgllahir.substr(0,4)//2015
					var bulan=tgllahir.substr(5,2)//01-12
					var tanggal=tgllahir.substr(8,2)//01-31
					$("#tgllahir").val(tanggal+"-"+bulan+"-"+tahun);
				  $("#asalsekolah").val(asalsekolah); 
				  $("#alamat").val(alamat); 
				  $("#kd_posisi").val(kd_posisi); 
				  $("#kd_kelas").val(kd_kelas); 
				  $("#jenkel").val(jenkel); 
				  //$("#tampil").append("<img src='"+foto+"' width='60' height='80' style='display: inline-block;'>"); 
				  waitingDialog.hide();
			}
			
		//Clear Modal atau menutup modal supaya tidak terjadi duplikat modal
		function clearModals()
		{
			$("#removeWarning").hide();
			//$("#nourut").val("").removeAttr( "disabled" );
			//$("#nip").val("").removeAttr( "disabled" );
			//$("#type").val("");
			$("#namafile").val("").removeAttr( "disabled" );
			//$("#tlahir").val("").removeAttr( "disabled" );
			//$("#tgllahir").val("").removeAttr( "disabled" );
			//$("#asalsekolah").val("").removeAttr( "disabled" );
			//$("#alamat").val("").removeAttr( "disabled" );
			//$("#kd_posisi").val("").removeAttr( "disabled" );
			//$("#kd_kelas").val("").removeAttr( "disabled" );
			//$("#jenkel").val("").removeAttr( "disabled" );
			$("#file").val("").removeAttr( "disabled" );
        	$("#tampil").html("").removeAttr("disabled");
        	//$('#hasil').hide();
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