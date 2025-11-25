<?php
//print_r($_GET);
//print_r($_POST);
//print_r($_FILES);
if(!$_SESSION['kode_user']){
	$kode_user=$_GET['kode_user'];
}else{
	$kode_user=$_SESSION['kode_user'];
}
//$hasil_alamat=mysql_fetch_array(mysql_query("select * FROM tb_alamat where kode_user='".$_SESSION['kode_user']."'"));
?>
<b>Daftar User</b>
<div class="box-tools pull-right">
    <button class="btn btn-danger btn-xs" type="button"  title="Tambah Usul KGB" data-toggle="modal" data-target="#baru"><i class="fa fa-plus"></i> User Baru</button>
</div>			            
<br>
<br>
        <div class="modal fade" id="baru" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <h4 class="modal-title" id="myModalLabel2">Input User Baru</h4>
                    </div>

						<!-- Form inside modal -->
						<form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=user&file=usersave">
                             <div class="panel-body">
								<div class="form-group">
                                        <div class="col-sm-12">
                                            <label>Unit Kerja</label>
                                              <select data-placeholder="Pilih Unit Kerja ..." class="form-control" tabindex="-2" name="kdlokasi">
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
								<div class="form-group">
										<div class="col-sm-12">
                                              <label>Username</label>
                                              <input type="text" class="form-control" placeholder="Username" name="username">
										</div>
								</div>
								<div class="form-group">
										<div class="col-sm-12">
                                              <label>Password</label>
                                              <input type="password" class="form-control" placeholder="Password" name="password">
										</div>
								</div>
								<div class="form-group">
										<div class="col-sm-12">
                                              <label>Nama</label>
                                              <input type="text" class="form-control" placeholder="Nama" name="nama">
										</div>
								</div>
							<div class="modal-footer">
                                <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-floppy-disk"></span> Simpan</button>
							</div>
						</div>
						</form>
					</div>
				</div>
			</div>
			<!-- /form modal -->



                      <div class="box box-warning">
                        <div class="box-body">
							 <table id="example2"  cellpadding="0" cellspacing="0" border="0" class="display" width="100%">
                             <thead>
                              <tr style="font-size:12px">
                                 <?php
                                if($_SESSION['kode_user']){
                                    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM users where kode_user='".$_SESSION['kode_user']."' order by kode_user desc");
                                } else {
                                    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM users order by kode_user desc");
                                }
                                if(!$_SESSION['kode_user']){
                                ?>
                                <?PHP
                                }
                                ?>
                                <th><center>No</center></th>
                                <th><center>Username</center></th>
                                <th><center>Password</center></th>
                                <th><center>Nama</center></th>
                                <th><center>Unit Kerja</center></th>
                                <th><center>Level</center></th>
                                <th><center>Tools</center></th>
                               </tr> 
                              </thead>
                            <?php
                            $nomor=$posisi+1;
							//$jumlah_row=mysql_num_rows($hasil);
                            while($baris_data=mysqli_fetch_array($hasil)){
                            $lokasi=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from eps_tablokb where KOLOK='$baris_data[kdlokasi]'"));
							//while($lokasi=mysql_fetch_array($cari_lokasi)){
                            ?>
                            <tr style="font-size:12px">
                                <td align="center"><?php echo $nomor;?></td>
                                <td><?php echo $baris_data['username'];?></td>
                                <td><?php echo $baris_data['password'];?></td>
                                <td><?php echo $baris_data['nama'];?></td>
                                <td><?php echo $baris_data['unit_kerja'];?></td>
                                <td><?php echo $baris_data['level'];?></td>
		                        <td class="text-center">
		                            <div class="btn-group">
                                        <a href="#" class="dropdown-toggle btn btn-link btn-icon"  title="Daftar Hak Akses Klik Kiri Mouse" data-toggle="dropdown">
                                            <i class="icon-cog3 spin form-control-feedback"></i> 
                                        </a>
										<ul class="dropdown-menu icons-right dropdown-menu-right">
											<li><a data-toggle="modal" href="#<?php echo $baris_data['kode_user'];?>"><i class="icon-users"></i> Daftar Hak Akses</a></li>
										</ul>
		                            </div>
		                        </td>
							</tr>


			<div class="modal fade" id="<?php echo $baris_data['kode_user'];?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title"><i class="icon-paragraph-justify2"></i> DAFTAR HAK AKSES</h4>
						</div>

						<!-- Form inside modal -->
						<form action="?modul=berkala&file=ab" method="post" role="form">

								<div class="form-group has-warning">
									<div class="row">
									<div class="col-sm-12">
										<label>Unit Kerja Username</label>
										<input type="text" name="lokasi" class="form-control" value="<?php echo $baris_data['unit_kerja'];?>" readonly="readonly" />
										<input type="hidden" name="kode_user" class="form-control" value="<?php echo $baris_data['kode_user'];?>">
										<input type="hidden" name="kdlokasi" class="form-control" value="<?php echo $baris_data['kdlokasi'];?>">
									</div>
                                    </div>
								</div>
								<div class="form-group has-warning">
									<div class="row">
										<div class="col-sm-12">

                                            <label>Unit Kerja</label>
                                            <select data-placeholder="Pilih Unit Kerja" name="kolok" class="select-multiple" multiple="multiple" tabindex="2">
                                                <?php     
												$select_aksesskpd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM aksesskpd WHERE kode_user='$baris_data[kode_user]'");
												$no=1;
												while($array_aksesskpd=mysqli_fetch_array($select_aksesskpd)){
												  if(substr($array_aksesskpd['akses_user'],0,1)=="A" || substr($array_aksesskpd['akses_user'],0,1)=="B" || substr($array_aksesskpd['akses_user'],0,1)=="C"){
													$a=$array_aksesskpd['akses_user'];
													$b=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT DISTINCT eps_tablok.NM FROM eps_tablok WHERE KD LIKE '$a%'"));
													if($b['NM']!=""){
													echo"<option value='$array_aksesskpd[akses_user]' selected=selected> $b[NM]</option>";
													}
													/*$a="02";
													$b=mysql_fetch_array(mysql_query("SELECT DISTINCT eps_tablok.NM FROM eps_tablok WHERE KD LIKE '$a%'"));
													$c[$no]="$b[NM]";
													$d=$no-1;
													$e=$c[$d];
													if($b[NM]!=$e){
														$selected[$no]=$b[KD];
													  echo"<option value='$array_aksesskpd[akses_user]' selected=selected>$b[NM]</option>";
													}
													*/
												  }else{
													$a=$array_aksesskpd['akses_user'];
													$gol5=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * from eps_tablokb where KOLOK LIKE'$a%' order by KOLOK");
													$b=mysqli_fetch_array($gol5);
													  echo"<option value='$array_aksesskpd[akses_user]' selected=selected> $b[NALOK]</option>";
													/*
													$a=$array_aksesskpd[akses_user];
													$gol5=mysql_query("SELECT * from eps_tablokb where KOLOK LIKE'$a%' AND (KOLOK like'%0200' OR KOLOK like'%0300' OR KOLOK like'%040%' OR KOLOK like'%050%' OR KOLOK like'%0600' AND ESEL='99') order by KOLOK");
													$b=mysql_fetch_array($gol5);
													$c[$no]="$b[NALOK]";
													$d=$no-1;
													$e=$c[$d];
													if($b[NALOK]!=$e && $b[NALOK]!=""){
														$selected[$no]=$b[KOLOK];
													  echo"<option value='$array_aksesskpd[akses_user]' selected=selected> $b[NALOK]</option>";
													}
													*/
												  }
												  $no++;
												}
												$jumlahselected=count($selected);
                                                          $gol=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * from eps_tablokb order by KOLOK");
														  $gol2=$gol['KOLOK'];//10000000
														  $gol3=substr($gol2,2,6)=="000000";
														  $gol4=substr($gol2,6,2)=="00";
														  $gol5=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * from eps_tablokb where KOLOK like'%000000' or (KOLOK like'%0200' and ESEL='99') or (KOLOK like'%0300' and ESEL='99') or (KOLOK like'%040%' and ESEL='99') or (KOLOK like'%050%' and ESEL='99') or (KOLOK like'%0600' and ESEL='99') order by KOLOK");
														  
                                                          while($array=mysqli_fetch_array($gol5)) {
															  if(substr($array['KOLOK'],0,1)=="A" || substr($array['KOLOK'],0,1)=="B" || substr($array['KOLOK'],0,1)=="C"){
																  $tablok=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_tablok WHERE KD='$array[KOLOK]'"));
																  $no=1;
																  while($no<=$jumlahselected){
																	  if($selected[$no]==$tablok['KD']){
																		$ada=$tablok['KD'];
																	  }
																	  $no++;
																  }
																  if($tablok['KD']!=$ada){
																  echo"<option value='$tablok[KD]'>$tablok[NM]</option>";
																  }
															  }else{
																  $no=1;
																  while($no<=$jumlahselected){
																	  if($selected[$no]==$array['KOLOK']){
																		$ada=$array['KOLOK'];
																	  }
																	  $no++;
																  }
																  if($array['KOLOK']!=$ada){
																	  echo "<option value='$array[KOLOK]'>$array[NALOK]</option>";
																  }
																  
															  }
															  $no++;
														  }
														  ?>
                                            </select>
										</div>
									</div>
								</div>
							<div class="modal-footer">
                                <button type="submit" class="btn btn-success btn-loading" data-loading-text="<i class='icon-spinner7 spin'></i> Processing"><i class="icon-database2"></i> Simpan</button>
								<button type="button" class="btn btn-warning" data-dismiss="modal"><i class="icon-cancel-circle"></i> Close</button>
							</div>

						</form>
					</div>
				</div>
			</div>
			<!-- /form modal -->
							<?php $nomor++; 
                            } 
							//}
                            ?>
                            </table>
                        </div>
                      </div>
                    </div>  
                                    
