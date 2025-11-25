<?php
//print_r($_POST);
$date=date("Y");
//echo $date;
//$kode=$_POST['kode'];
//$tahun=$_POST['tahun'];
//$cari_scan=mysql_fetch_array(mysql_query("select * from tb_surat where kode='$kode'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd order by kodeskpd"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select count(tahun) as counttahun from tb_surat where tahun='$date'");
$jumlah_record=mysqli_fetch_array($hitung);
			$no=$jumlah_record['counttahun'];
?>
<HTML>
<HEAD>
</HEAD>
<BODY>
		<!-- Modal Popup -->
<form enctype="multipart/form-data" name="form1" class="form-horizontal" action="cetakdisposisi.php" method="post" target="_blank"/>
<?PHP
if(isset($_POST['tahun'])&&($_POST['kode'])){
	$tahun_input_surat_masuk=$_POST['tahun'];
	$kodea=$_POST['kode'];
	$cari_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenis where kode='$kodea'"));
}elseif(isset($_GET['tahun'])&&($_GET['kode'])){
	$tahun_input_surat_masuk=$_GET['tahun'];
	$kodea=$_GET['kode'];
	$cari_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenis where kode='$kodea'"));
}
?>
<?php
	//echo $cari_jenis;
?>
<div class="box box-solid box-info">
  <!-- form start -->
        <div class="box-header with-border">
          <h3 class="box-title"><i class="fa fa-envelope"></i> Input Surat Masuk Tahun <?php echo $date;?></h3>
            <div class="box-tools pull-right">
		        <a href="#"><button type="button" title="Back" class="btn btn-info">Jumlah Data : <?php echo $no;?></button></a>
            </div>    
        </div><!-- /.box-header -->
	    <div class="box-body">
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
                  <div style="left:inherit" class="col-sm-3">Tahun</div>
              <div class="col-sm-2">
                <input type="text" name="tahun" class="form-control" readonly value="<?php echo date("Y");?>"/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Sifat Surat</div>
              <div class="col-sm-2">
                  <select class="form-control select2" name="kode"/>
                  <option value="">Pilih Jenis Surat</option>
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
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Surat Dari</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="kodeskpd"/>
                  <option value="">Pilih SKPD</option>
					  <?php
					      $arrayskpd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd order by kodeskpd");
						  while($array_skpd=mysqli_fetch_array($arrayskpd)){
                          echo "<option value=\"$array_skpd[kodeskpd]\">$array_skpd[skpd]</option>\n";
						  }
                        ?>
                  </select>
              </div>
		  </div>
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Nomor Surat</div>
 			  <font style="vertical-align:inherit"><span id="pesan"></span></font>
              <div class="col-sm-4">
                <input type="text" name="nosurat" id="nosurat" class="form-control" autocomplete="off" required/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Indeks</div>
              <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Indeks" id="indeks" name="indeks" readonly="readonly">
			  </div>
              <div class="col-sm-1">
                <!--<input type="text" name="indeks" class="form-control" autocomplete="off" required/>-->
                <button id="cari" type="button" class="btn btn-danger"><i class="glyphicon glyphicon-search"></i></button>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Kode Klasifikasi</div>
              <div class="col-sm-2">
                <input type="text" class="form-control" name="kodekla" placeholder="Kode Klasifikasi" id="kodekla" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Tanggal Surat</div>
              <div class="col-sm-2">
                 <input type="text" name="tglsurat" class="form-control" id="reservation2" data-inputmask="'alias': 'dd-mm-yyyy'" data-mask/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Lampiran</div>
              <div class="col-sm-3">
                <input type="text" name="lampiran" class="form-control" autocomplete="off" required/>
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Perihal Surat</div>
              <div class="col-sm-8">
                <textarea type="text" name="perihal" rows="4" class="form-control" required></textarea>
              </div>
		  </div>
		  <div class="form-group">
          	  <div class="col-sm-1"></div>
                  <div style="left:inherit" class="col-sm-3">Add Scan Surat</div>
                  <div class="col-sm-8">
                        <input type="file" name="gambar">
                  </div>    
          </div>    
          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
                  <div style="left:inherit" class="col-sm-3">Tanggal Diterima</div>
              <div class="col-sm-2">
                 <input type="text" name="tglditerima" class="form-control" value="<?php echo tgl_indonesia2(date("Y-m-d"));?>" readonly/>                 	
              </div>
		  </div>          
          <div class="box-body" style="background-color:#ccccff">
                  <div class="form-actions text-right">
                        <button type="sumbit" class="btn btn-flat btn-success" onClick="simpan();"><i class="glyphicon glyphicon-floppy-saved"></i> Simpan</button>
                  </div>
         </div>	
		</div>
  	</div>
</div>  
<!-- /form modal -->
<div class="modal fade" id="baru" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Anda Yakin Data Ini Sudah Benar dan Mau Disimpan ?
            </div>
            <div class="modal-footer">
                  <button type="submit" onClick="validTextbox();" class="btn btn-flat btn-success">OK</button>
                  <button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Batal</button>
            </div>
		</div>
	</div>
</div>                              
</form>  
        <script type="text/javascript"> 
            function simpan(){
				 if (document.form1.kode.value == "") {
					  alert("Jenis Surat masih kosong");
					  return(false);
				 }else if(document.form1.kodeskpd.value == ""){
					  alert("SKPD masih kosong");
					  return(false);
				 }else if(document.form1.nosurat.value == ""){
					  alert("Nomor Surat masih kosong");
					  return(false);
				 }else if(document.form1.tglsurat.value == ""){
					  alert("Tanggal Surat masih kosong");
					  return(false);
				 }else if(document.form1.lampiran.value == ""){
					  alert("Lampiran masih kosong");
					  return(false);
				 }else if(document.form1.perihal.value == ""){
					  alert("Perihal masih kosong");
					  return(false);
				 }else{
					$("#loading").html('loading...');  
					$.post("#", $("form").serialize(), function(hasil){  
						$("#loading").html(hasil);
						window.location.href="?modul=arsip&file=inputsuratmasuk";
						loadData(); //optional, untuk langsung menampilkan data
					});  
				 }
            }  
        </script>    
          		                        
            <div class="modal" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Ketik Kode Klasifikasi Atau Klasifikasi
                  </div>
                  <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-12">
                                <input type="text" name="indeks" id="caribuku" class="form-control" autocomplete="off" autofocus/>
                            </div>
                        </div><br />
                        <div class="form-group">                        
 	                       <div id="tampilbuku" class="col-lg-12"></div>
                        </div>   
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-xs btn-success" data-dismiss="modal">Batal</button>
                  </div>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
<script>
    $(function(){

        $("#cari").click(function(){
            $("#myModal2").modal("show");
        })
        
        $("#caribuku").keyup(function(){
            var caribuku=$("#caribuku").val();
			$.ajax({
				url:"modul/mod_arsip/carijabatan.php",
				type:"POST",
				data:"caribuku="+caribuku,
				cache:false,
				success:function(html){
					$("#tampilbuku").html(html);
				}
			})
        })
		$("#cari").click(function(){
			var caribuku=$("#caribuku").val();
			$.ajax({
				url:"modul/mod_arsip/carijabatan.php",
				type:"POST",
				data:"caribuku="+caribuku,
				cache:false,
				success:function(html){
					$("#tampilbuku").html(html);
				}
			})
		})
        $(".tambah").click(function(){
			alert("Masuk");
			var kodekla=$.attr("kodekla");
            var indeks=$.attr("indeks");
			
            $("#kodekla").val(kodekla);
            $("#indeks").val(indeks);
            $("#myModal2").modal("hide");
        })		
	})
</script>  
    <script type="text/javascript">
            $("#close").delay(2000).fadeOut();
            //$("#close").text(res.msg).slideDown(100).delay(3000).slideUp(100);
    </script>
		
		<script>
		
		    //Tampilkan Modal 
			function showModals( kdusul )
			{
				waitingDialog.show();
				clearModals();
				
				// Untuk Eksekusi Data Yang Ingin di Edit atau Di Hapus 
				if( kdusul )
				{
					$.ajax({
						type: "POST",
						url: "modul/mod_arsip/crud.php",
						dataType: 'json',
						data: {kdusul:kdusul,type:"get"},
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
					$("#myModalLabel").html("Tambah Usul");
					$("#type").val("new"); 
					waitingDialog.hide();
				}
			}
			
			//Data Yang Ingin Di Tampilkan Pada Modal Ketika Di Edit 
			function setModalData( data )
			{
				$("#myModalLabel").html(data.nousul);
				$("#kdusul").val(data.kdusul);
				$("#type").val("edit");
				$("#nousul").val(data.nousul);
				$("#tglusul").val(data.tglusul);
				$("#perihal").val(data.perihal);
				$("#jml").val(data.jml);
				$("#myModals").modal("show");
			}
			
			//Submit Untuk Eksekusi Tambah/Edit/Hapus Data 
			function submitUser()
			{
				var formData = $("#formUser").serialize();
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_arsip/crud.php",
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
			function deleteUser( kdusul )
			{
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_arsip/crud.php",
					dataType: 'json',
					data: {kdusul:kdusul,type:"get"},
					success: function(data) {
						$("#removeWarning").show();
						$("#myModalLabel").html("Hapus Data");
						$("#kdusul").val(data.kdusul);
						$("#nousul").val(data.nousul).attr("disabled","true");
						$("#type").val("delete");
						$("#tglusul").val(data.tglusul).attr("disabled","true");
						$("#perihal").val(data.perihal).attr("disabled","true");
						$("#jml").val(data.jml).attr("disabled","true");
						$("#myModals").modal("show");
						waitingDialog.hide();			
					}
				});
			}
			
			//Clear Modal atau menutup modal supaya tidak terjadi duplikat modal
			function clearModals()
			{
				$("#removeWarning").hide();
				$("#kdusul").val("").removeAttr( "disabled" );
				$("#nousul").val("").removeAttr( "disabled" );
				$("#tglusul").val("").removeAttr( "disabled" );
				$("#perihal").val("").removeAttr( "disabled" );
				$("#type").val("");
				$("#jml").val("").removeAttr( "disabled" );
			}
			
			function linkData()
			{
				waitingDialog.show();
				$.ajax({
					type: "POST",
					url: "modul/mod_arsip/data-gol-i-dan-ii.php",
					dataType: 'json',
					data: linkData,
					success: function(data) {
						waitingDialog.hide();	
						//alert('masuk');
					}
				});
			}
		</script>
	</BODY>
</HTML>