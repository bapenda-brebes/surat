<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<div class="panel-body">
        <div class="form-inline">
            <div class="form-group">
                <label>Kode Jabatan</label>
                <input type="text" class="form-control" placeholder="Kode" id="KODE">
            </div>
            <div class="form-group">
                <label class="sr-only">Nama Jabatan</label>
                <input type="text" class="form-control" placeholder="Nama Jabatan" id="NAMA" readonly="readonly">
            </div>
            <div class="form-group">
                <label class="sr-only">Klik Plus</label>
                <button id="tambah" class="btn btn-primary"><i class="glyphicon glyphicon-plus"></i></button>
            </div>
            <div class="form-group">
                <label class="sr-only">Pengarang</label>
                <button id="cari" class="btn btn-default"><i class="glyphicon glyphicon-search"></i></button>
            </div>
        </div>
    </div>

            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Cari Nama Jabatan
                  </div>
                  <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-4">
                            	Ketik Nama Jabatan
                            </div>    
                            <div class="col-sm-8">
                                <input type="text" name="caribuku" id="caribuku" class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">                        
 	                       <div id="tampilbuku" class="col-sm-12"></div>
                        </div>   
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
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
				url:"modul/mod_berkala/carijabatan.php",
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
				url:"modul/mod_berkala/carijabatan.php",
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
			var KODE=$.attr("KODE");
            var NAMA=$.attr("NAMA");
			
            $("#KODE").val(KODE);
            $("#NAMA").val(NAMA);
            $("#myModal2").modal("hide");
        })		
	})
</script>  
<script>  
			function deleteUser( kdusul )
			{
				clearModals();
				$.ajax({
					type: "POST",
					url: "modul/mod_berkala/crud.php",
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
			function tambah()
			{
				$("#KODE").val(KODE);
				$("#NAMA").val(NAMA);
			}
			
</script>			
</body>
</html>