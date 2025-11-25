<b>Daftar Admin</b>
<div class="box-tools pull-right">
	<button class="btn btn-danger btn-xs" type="button"  title="Tambah Usul KGB" data-toggle="modal" data-target="#baru"><i class="fa fa-plus"></i> Admin Baru</button>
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
						<form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=user&file=adminsave">
                            <div class="panel-body">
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
                                    $hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM userbkd order by kode_user");
                                ?>
                               <th bgcolor="E0EEEE"><center>No</center></th>
                                <th bgcolor="E0EEEE"><center>Username</center></th>
                                <th bgcolor="E0EEEE"><center>Password</center></th>
                                <th bgcolor="E0EEEE"><center>Nama</center></th>
                                <th bgcolor="E0EEEE"><center>Level</center></th>
                               </tr> 
                              </thead>
                            <?php
                            $no=1;
							//$jumlah_row=mysql_num_rows($hasil);
                            while($baris_data=mysqli_fetch_array($hasil)){
                            ?>
                            <tr style="font-size:12px">
                                <td align="center"><?php echo $no;?></td>
                                <td><?php echo $baris_data['username'];?></td>
                                <td><?php echo $baris_data['password'];?></td>
                                <td><?php echo $baris_data['nama'];?></td>
                                <td><?php echo $baris_data['level'];?></td>
							</tr>
							<?php $no++; 
                            } 
                            ?>
                            </table>
                        </div>
                      </div>
                    </div>  
                                    
