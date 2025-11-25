<?PHP
require_once '../../koneksi.php';
?>
<script>
function isiKodeLokasi(valuekodekla, valueindeks){
	$("#myModal2").modal("hide");
	$("#kodekla").val(valuekodekla);
	$("#indeks").val(valueindeks);
	$("#caribuku").val('');
	window.document = null; 
}
</script>
<?PHP
if($_POST['caribuku']!=""){ ?>
<table class="table table-striped table-bordered">
        <thead>
            <tr>
                <td>Kode</td>
                <td>Klasifikasi</td>
                <td>Pilih</td>
            </tr>
        </thead>
		<?php
			$cari_lokasi=mysqli_query($GLOBALS["___mysqli_ston"], "select * from tb_pola WHERE indeks LIKE '%".$_POST['caribuku']."%' or kodekla LIKE '%".$_POST['caribuku']."%'");
			while($baris_data=mysqli_fetch_array($cari_lokasi)){
				?>
				<tr>
					<td><?php echo $baris_data['kodekla'];?></td>
					<td><?php echo $baris_data['indeks'];?></td>
					<td><a href="#" onclick="isiKodeLokasi('<?php echo $baris_data['kodekla'];?>', '<?php echo $baris_data['indeks'];?>')"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Pilih</button></a></td>
				</tr><?PHP 
			} ?>
    </table>
<?PHP } ?>