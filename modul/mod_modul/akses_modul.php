<script type="text/javascript" src="modul/mod_modul/ajax.js">
</script>
<div id="div_akses_berkala"></div>
<?PHP 
switch($_GET['akses_modul']){
	case"berkala":
		if($_GET['kode_user']){ ?>
            <a href="?modul=berkala&file=akses_berkala&form_tambah=<?php echo $_GET['kode_user'] ;?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Akses SKPD</a>
<br />
<br />
    <div class="box box-warning">
	    <div class="box-body table-responsive no-padding">
			<table class="table table-hover">
			<thead><tr><td>No</td><td>User</td><td>Nama</td><td>Nama Lokasi</td>
			<td><input type="checkbox" name="akses1[]" onclick="checkAllAksesBerkala(this, <?php echo $_GET['kode_user'] ;?>, 'akses1')"> Gol 34</td>
			<td><input type="checkbox" name="akses2[]" onChange="checkAllAksesBerkala(this, <?php echo $_GET['kode_user'] ;?>, 'akses2')"> Gol 12</td>
			<td><input type="checkbox" name="akses3[]" onChange="checkAllAksesBerkala(this, <?php echo $_GET['kode_user'] ;?>, 'akses3')"> Guru</td></tr></thead>
			<tbody>
			<?PHP $select_akses_berkala=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user='".$_GET['kode_user']."'"); 
			$jumlah_akses_berkala=mysqli_num_rows($select_akses_berkala);
			if($jumlah_akses_berkala==0){ ?>
				<tr><td colspan="5"></td></tr>
			<?PHP
			}else{
				$no=1;
				while($akses_berkala=mysqli_fetch_array($select_akses_berkala)){ 
					if(substr($akses_berkala['kd'],2,6)!="000000"){
						$tablokb=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablokb WHERE KOLOK='".$akses_berkala['kolok']."'"));
						$unitkerja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablokb WHERE KOLOK='".$akses_berkala['kolok']."'"));
						$kd_unitkerja=$unitkerja['KOLOK'];
						$nama=$unitkerja['NALOK'];
					}else{
						$tablokb=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablokb WHERE KOLOK='".$akses_berkala['kolok']."'"));
						$unitkerja=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablok WHERE KD LIKE '".substr($akses_berkala['kolok'],0,2)."%'"));
						$kd_unitkerja=$unitkerja['KD'];
						$nama=$unitkerja['NM'];
						
					}
					$users=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM users WHERE kode_user='".$akses_berkala['kode_user']."'"));
					?>
					<tr><td><?php echo $no;?></td><td><?php echo $users['username'];?></td><td><?php echo $nama;?></td><td><?php echo $tablokb['NALOK'];?></td>
					<td class="col-md-1"><input type="checkbox" name="akses1" value="Y" onClick="tambahAksesBerkala('<?php echo $_GET['kode_user'];?>','<?php echo $kd_unitkerja;?>','<?php echo $tablokb['KOLOK'];?>',this.name,this)"<?php echo ($akses_berkala['akses1']=="Y")?" checked":"";?>> Akses 1</td>
					<td class="col-md-1"><input type="checkbox" name="akses2" value="Y" onClick="tambahAksesBerkala('<?php echo $_GET['kode_user'];?>','<?php echo $kd_unitkerja;?>','<?php echo $tablokb['KOLOK'];?>',this.name,this)"<?php echo($akses_berkala['akses2']=="Y")?" checked":"";?>> Akses 2</td>
					<td class="col-md-1"><input type="checkbox" name="akses3" value="Y" onClick="tambahAksesBerkala('<?php echo $_GET['kode_user'];?>','<?php echo $kd_unitkerja;?>','<?php echo $tablokb['KOLOK'];?>',this.name,this)"<?php echo ($akses_berkala['akses3']=="Y")?" checked":"";?>> Akses 3</td></tr>
					<?PHP
					$no++;
				}
			}
			?>
			</tbody>
			</table>
		</div>
	</div>                    
			<?PHP
		}elseif($_GET['form_tambah']){ ?>
			<form method="post" action="entridata.php">
			<div class="form-group">
				<label class="col-sm-2 control-label">Full width select: </label>
				<div class="col-sm-10">
					<input type="text" name="modul" value="akses_berkala">
					<input type="text" name="aksi" value="tambah">
					<select name="kode_user" data-placeholder="Pilih Kode User" class="select-full" tabindex="2">
						<?PHP
						$select_users=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM users WHERE kode_user='".$_GET['form_tambah']."'");
						while($users=mysqli_fetch_array($select_users)){ ?>
							<option value="<?php echo $users['kode_user'];?>"><?php echo $users['unit_kerja'];?></option>
						<?PHP
						} ?>
					</select>
					<select name="lokasi" data-placeholder="Pilih Unit Kerja" class="select-full" tabindex="2">
						<option value=""></option> 
						<?php      
						$gol=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * from eps_tablokb order by KOLOK");
						$gol2=$gol['KOLOK'];//10000000
						$gol3=substr($gol2,2,6)=="000000";
						$gol4=substr($gol2,6,2)=="00";
						$gol5=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * from eps_tablokb where KOLOK like'%000000' or (KOLOK like'%040%' and ESEL='99') or (KOLOK like'%050%' and ESEL='99') order by KOLOK");
						while($array=mysqli_fetch_array($gol5)) {
							if(substr($array['KOLOK'],0,1)=="A" || substr($array['KOLOK'],0,1)=="B" || substr($array['KOLOK'],0,1)=="C"){
								$tablok=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablok WHERE KD='$array[KOLOK]'"));
								echo "<option value='$tablok[KD]'>$tablok[NM]</option>";
							}else{
							  echo "<option value='$array[KOLOK]'>$array[NALOK]</option>";
							}
						}
						?>
					</select>
				</div>
			</div>
			<button class="btn btn-primary" type="submit">Tambah Akses Berkala</button>
			</form>
		<?PHP	
		}else{ ?>
  <div class="box box-warning">
    <div class="box-body">
         <table id="example2"  cellpadding="0" cellspacing="0" border="0" class="display" width="100%">
			<thead>
            <tr>
            <td>No</td>
            <td></td>
            <td>Kode User</td>
            <td>Username</td>
            <td>Nama</td>
            <td>Unit Kerja</td>
            </tr>
            </thead>
			<tbody>
			<?PHP $select_users=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM users"); 
			$jumlah_users=mysqli_num_rows($select_users);
			if($jumlah_users==0){ ?>
				<tr><td colspan="5"></td></tr>
			<?PHP
			}else{
				$satu=1;
				while($users=mysqli_fetch_array($select_users)){ ?>
					<tr><td><?php echo $satu;?></td><td><a class="btn btn-primary btn-xs" href="?modul=modul&file=akses_modul&akses_modul=berkala&kode_user=<?php echo $users['kode_user'];?>"><i class="fa fa-check"></i></a></td><td><?php echo $users['kode_user'];?></td><td><?php echo $users['username'];?></td><td><?php echo $users['nama'];?></td><td><?php echo $users['unit_kerja'];?></td></tr>
					<?PHP
					$satu++;
				}
			}
			?>
			</tbody>
			</table>
	</div>
  </div>
		<?PHP
		}
	break;
}
?>