<?php
//print_r($_GET);
$id=$_GET['id'];
//$kode=$_GET['kode'];
//$no_agenda=$_GET['no_agenda'];
//$tahun=$_GET['tahun'];

if(isset($_POST['tahun'])){
	$tahun=$_POST['tahun'];
}elseif(isset($_GET['tahun'])){
	$tahun=$_GET['tahun'];
}
$arrayskpd2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_surat where id='".$_GET['id']."'"));
$cari_jenis=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_jenis where kode='".$arrayskpd2['kode']."'"));
$arrayskpd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd order by kodeskpd"));
$hitung=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_surat where id='".$_GET['id']."'");
$jumlah_record=mysqli_num_rows($hitung);
			$no=($jumlah_record)+1;
			if (strlen($no)==1) {
				$no="000".$no;
			}elseif (strlen($no)==2) {
				$no="00".$no;
			}elseif (strlen($no)==3) {
				$no="0".$no;
			}elseif (strlen($no)==4) {
				$no=$no;
			}
?>
<HTML>
<HEAD>
</HEAD>
<BODY>
		<!-- Modal Popup -->
<form enctype="multipart/form-data" class="form-horizontal" method="post" action="?modul=arsip&file=updatesuratmasuk"/>
<input type="hidden" name="kode" value="<?php echo $arrayskpd2['kode'];?>"/>
<input type="hidden" name="tahun" value="<?php echo $arrayskpd2['tahun'];?>"/>
<input type="hidden" name="noagenda" value="<?php echo $arrayskpd2['no_agenda'];?>"/>
<input type="hidden" name="id" value="<?php echo $_GET['id'];?>"/>
<div class="box box-solid box-info">
  <!-- form start -->
        <div class="box-header with-border">
          <h3 class="box-title"><i class="fa fa-envelope-o"></i> Edit Surat Masuk <?php echo $cari_jenis['jenis'];?> Nomor Agenda <?php echo $arrayskpd2['no_agenda'];?> Tahun <?php echo $arrayskpd2['tahun'];?></h3>
            <div class="box-tools pull-right">
		        <a href="?modul=arsip&file=daftarsuratmasuk&tahun=<?php echo $arrayskpd2['tahun'];?>"><button type="button" title="Back" class="btn btn-info"><i class="fa fa-mail-reply"></i></button></a>
            </div>    
        </div><!-- /.box-header -->
	    <div class="box-body">
          <div class="form-group">
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Surat Dari</div>
              <div class="col-sm-8">
                  <select class="form-control select2" name="kodeskpd"/>
					  <?php
					      $arrayskpd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd order by kodeskpd");
						  while($array_skpd=mysqli_fetch_array($arrayskpd)){
						 echo($array_skpd['kodeskpd']==$arrayskpd2['kodeskpd'])?"<option value='$array_skpd[kodeskpd]' selected>$array_skpd[skpd]</option>":"<option value='$array_skpd[kodeskpd]'>$array_skpd[skpd]</option>";
						  }
                        ?>
                  </select>
              </div>
		  </div>
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Nomor Surat</div>
              <div class="col-sm-4">
                <input type="text" name="nosurat" class="form-control" autocomplete="off" value="<?php echo $arrayskpd2['nosurat'];?>" required/>
              </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Indeks</div>
              <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Indeks" id="indeks" name="indeks" value="<?php echo $arrayskpd2['indeks'];?>" readonly="readonly">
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
                <input type="text" class="form-control" name="kodekla" placeholder="Kode Klasifikasi" id="kodekla" value="<?php echo $arrayskpd2['kodekla'];?>" readonly="readonly">
                <!--<input type="text" name="kodekla" class="form-control" autocomplete="off" required/>-->
              </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Tanggal Surat</div>
              <div class="col-sm-2">
                 <input type="text" name="tglsurat" class="form-control" id="reservation2" data-inputmask="'alias': 'dd-mm-yyyy'" value="<?php echo tgl_indonesia2($arrayskpd2['tglsurat']);?>" data-mask required/>                 	
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Perihal Surat</div>
              <div class="col-sm-8">
                <textarea type="text" name="perihal" rows="3" class="form-control" required><?php echo $arrayskpd2['perihal'];?></textarea>
              </div>
		  </div>                
		  <div class="form-group">
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Add Scan Surat</div>
              <div class="col-sm-4"><input type="text" class="form-control" value="<?php echo $arrayskpd2['gambar_user'];?>" readonly/></div>
              <div class="col-sm-4">
                  <input type="file" class="form-control" name="gambar">
              </div>
		  </div>
          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Diterima Tanggal Surat</div>
              <div class="col-sm-2">
                 <input type="text" name="tglditerima" class="form-control" value="<?php echo tgl_indonesia2($arrayskpd2['tglditerima']);?>" readonly/>                 	
              </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Isi Disposisi Kepala</div>
              <div class="col-sm-6">
					<table  border="0"  width="100%">
                      <tr style="font-size:12px">
                        <td width="5%"></td>
                        <td></td>
                       </tr> 
                      <?php
				  	  $cekdisposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_disposisi order by kodedisposisi"));
				  	  $cekdisposisi=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_disposisi_suratmasuk where no_agenda='".$arrayskpd2['no_agenda']."' and tahun='".$arrayskpd2['tahun']."' order by kodedisposisi");
					  	  	while($cek2dis=mysqli_fetch_array($cekdisposisi)){
	 				  	    $cekdisposisi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_disposisi where kodedisposisi='".$cek2dis['kodedisposisi']."'order by kodedisposisi"));
							$cekdisposisi3=$cekdisposisi2['kodedisposisi']-$cekdisposisi4['kodedisposisi'];
							  ?>
							  <tr><input type="hidden" value="<?php echo $cek2dis['kodedisposisi'];?>" name="nip[]"/>
                              <td><input type="checkbox" value=1 <?php echo $cek2dis['disposisi']==1 ? ' checked' : ''; ?> name="asli[<?php echo $cekdisposisi3;?>]"/></td>
                              <td><?php echo $cekdisposisi2['disposisi'];?></td>
							  </tr>
						  <?php } ?>
                      
                     </table>     
              </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Diteruskan Kepada</div>
              <div class="col-sm-6">
					<table  border="0" width="100%">
                      <tr style="font-size:12px">
                        <td width="5%"></td>
                        <td></td>
                       </tr> 
                      <?php
				  	  $cekdisposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi order by kode_kasi"));
				  	  $cekdisposisi=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi order by kode_kasi");
					  	  	while($cek2dis=mysqli_fetch_array($cekdisposisi)){
	 				  	    $cekdisposisi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_kasi where kode_kasi='".$cek2dis['kode_kasi']."'order by kode_kasi"));
							$cekdisposisi3=$cekdisposisi2['kode_kasi']-$cekdisposisi4['kode_kasi'];
							if($cek2dis['kode_kasi']==2 || $cek2dis['kode_kasi']==3){

}else{
							  
?>
							  <tr><input type="hidden" value="<?php echo $cek2dis['kode_kasi'];?>" name="nip2[]"/>
                              <td><input type="checkbox" value=1 <?php echo $cek2dis['kasi']==1 ? ' checked' : ''; ?> name="asli2[<?php echo $cekdisposisi3;?>]"/></td>
                              <td><?php echo $cekdisposisi2['kasi'];?></td>
							  </tr>
						  <?php 
}} ?>
                      
                     </table>     
              </div>
		  </div>          

          <div class="form-group">	
          	  <div class="col-sm-1"></div>	
              <div style="left:inherit" class="col-sm-3">Tanggal Diteruskan</div>
              <div class="col-sm-2">
                 <input type="text" name="tglditeruskan" class="form-control" id="reservation3" data-inputmask="'alias': 'dd-mm-yyyy'" value="<?php echo tgl_indonesia2($arrayskpd2['tglditeruskan']);?>" data-mask required/>                 	
              </div>
		  </div>          
          <div class="form-group">	
          	  <div class="col-sm-1"></div>
              <div style="left:inherit" class="col-sm-3">Catatan Kepala</div>
              <div class="col-sm-8">
                <textarea type="text" name="disposisi2" rows="2" class="form-control"><?php echo $arrayskpd2['disposisi2'];?></textarea>
              </div>
		  </div>                
<?php
$disposisi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='1'"));
$disposisi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='2'"));
$disposisi3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='3'"));
$disposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='4'"));
$disposisi5=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='5'"));
$disposisi6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi where kode_kasi='6'"));

$isidisposisi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='1'"));
$isidisposisi2=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='2'"));
$isidisposisi3=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='3'"));
$isidisposisi4=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='4'"));
$isidisposisi5=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='5'"));
$isidisposisi6=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM tb_kasi_suratmasuk where no_agenda='$arrayskpd2[no_agenda]' and tahun='$arrayskpd2[tahun]' and kode_kasi='6'"));
?>

          <div class="form-group">	
              <div class="col-sm-3" align="center"><?php echo $disposisi['kasi'];?></div>

<div class="col-sm-3" align="center"><?php echo $disposisi4['kasi'];?></div>
<div class="col-sm-3" align="center"><?php echo $disposisi5['kasi'];?></div>
<div class="col-sm-3" align="center"><?php echo $disposisi6['kasi'];?></div>
		  </div>                
          <div class="form-group">	
              <div class="col-sm-3">
                <textarea type="text" name="isidisposisi" rows="2" class="form-control"><?php echo $isidisposisi['disposisi'];?></textarea>
              </div>
              <div class="col-sm-3">
                <textarea type="text" name="isidisposisi2" rows="2" class="form-control"><?php echo $isidisposisi4['disposisi'];?></textarea>
              </div>
              <div class="col-sm-3">
                <textarea type="text" name="isidisposisi3" rows="2" class="form-control"><?php echo $isidisposisi5['disposisi'];?></textarea>
              </div>
<div class="col-sm-3">
                <textarea type="text" name="isidisposisi3" rows="2" class="form-control"><?php echo $isidisposisi6['disposisi'];?></textarea>
              </div>
		  </div>                

          <div class="box-body" style="background-color:#ccccff">
                  <div class="form-actions text-right">
                        <a data-toggle="modal" href="#baru" title="Simpan Data"><button type="button" class="btn btn-flat btn-success"><i class="fa fa-floppy-o"></i> Simpan</button></a>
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
                  <button type="submit" class="btn btn-flat btn-success">OK</button>
                  <button type="button" class="btn btn-flat btn-danger" data-dismiss="modal">Batal</button>
            </div>
		</div>
	</div>
</div>                              
</form>            		                        
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    Cari Indeks
                  </div>
                  <div class="panel-body">
                        <div class="form-group">
                            <div class="col-sm-3">
                            	Ketik Klasifikasi
                            </div>    
                            <div class="col-sm-9">
                                <input type="text" name="indeks" id="caribuku" class="form-control" autocomplete="off">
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
			//alert("Masuk");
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
</BODY>
</HTML>