<div class="block" id="refreshpesan">
<div class="row">
<div class="col-md-3">
<?PHP
$query_chat=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT DISTINCT pengirim, penerima FROM eps_pesan WHERE pengirim='".$_SESSION['userkgb']."'");
while($chat=mysqli_fetch_array($query_chat)){
	$chatbkd=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM userbkd WHERE username='".$chat['penerima']."'"));
	if($chatbkd==1){
		$userbkd=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM userbkd WHERE username='".$chat['penerima']."'")); ?>
		<ul class="message-list">
        <li>
        <div class="clearfix">
            <div class="chat-member">
                <a href="?modul=pesan&file=contact&username=<?=$userbkd['username']?>"><img src="http://placehold.it/300" alt="">
                <h6><?=$userbkd['nama']?> <span class="status status-default"></span> <small>&nbsp; /&nbsp; <?=$userbkd['level']?></small></h6>
                </a> 
            </div>
        </div>
        </li>
        </ul>
        <?PHP		
	}
	$chatusers=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM users WHERE username='".$chat['penerima']."'"));
	if($chatusers==1){
		$users=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM users WHERE username='".$chat['penerima']."'")); ?>
		<ul class="message-list">
        <li>
        <div class="clearfix">
            <div class="chat-member">
                <a href="?modul=pesan&file=contact&username=<?=$users['username']?>"><img src="http://placehold.it/300" alt="">
                <h6><?=$users['nama']?> <span class="status status-default"></span> <small>&nbsp; /&nbsp; <?=$users['level']?></small></h6>
                </a> 
            </div>
        </div>
        </li>
        </ul>
        <?PHP
	}
}
?>
</div>
<div class="col-md-9" id="kirim-pesan">
          <ul class="message-list" onmousemove="changePercakapan(pengirim.value,penerima.value)">
          <li>
              <form class="form-horizontal" id="id_form" action="proses_unggah.php" method="post" enctype="multipart/form-data" target="frameunggah" onsubmit="submitForm(this); return false;">
              <?PHP //print_r($_SERVER); print_r($_SESSION); ?>
              <input type="hidden" id="modul" name="modul" class="form-control" value="kirim_pesan" />
              <input type="hidden" id="pengirim" name="pengirim" class="form-control" placeholder="Pengirim" value="<?=$_SESSION['userkgb']?>">
              <select data-placeholder="Pilih Users ..." class="select-full" tabindex="2" id="penerima" name="penerima" onchange="changePercakapan(pengirim.value,this.value)">
                <option value=""></option>
                <?php      
                $select_userbkd=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM userbkd ORDER BY nama ASC");
                while($userbkd=mysqli_fetch_array($select_userbkd)){
					if($userbkd['username']==$_GET['username']){
						echo"<option value='$userbkd[username]' selected=selected>$userbkd[nama]</option>";
					}else{
						echo"<option value='$userbkd[username]'>$userbkd[nama]</option>";
					}
                }
                $select_users=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM users ORDER BY nama ASC");
                while($users=mysqli_fetch_array($select_users)){
                    if($users['username']==$_GET['username']){
						echo"<option value='$users[username]' selected=selected>$users[nama]</option>";
					}else{
						echo"<option value='$users[username]'>$users[nama]</option>";
					}
                }
                ?>
              </select>
              <textarea id="pesan" name="pesan" class="form-control" rows="3" cols="1" placeholder="Enter your message..."></textarea>
              <div class="message-controls">
                  <div class="pull-right">
                      <div class="upload-options">
                          <input id="file_pesan" name="file_pesan" type="file" />
                      </div>
                      <input type="submit"  id="submit-btn" value="Kirim Pesan" class="btn btn-danger btn-loading" />
                      <img src="images/ajax-loader.gif" id="loading-img" style="display:none;" alt="Please Wait"/>
                  </div>
              </div>
              </form>
              <div class="chat" id="chat">
			  <?
              $percakapan="select * FROM eps_pesan where pengirim='".$_SESSION['userkgb']."' AND penerima='".$_GET['username']."' OR pengirim='".$_GET['username']."' AND penerima='".$_SESSION['userkgb']."' order by kdpesan desc";
			  $hasil=mysql_query($percakapan);
              while($baris_data=mysql_fetch_array($hasil)){
				  if($baris_data[pengirim]==$_SESSION['userkgb']){ ?>
					  <div class="message reversed">
						  <a class="message-img" href="#"><img src=images/pesan/"<?=$baris_data[file]?>" alt=""></a>
						  <div class="message-body">
							  <?php echo $baris_data[pesan];?>
							  <?PHP
                              if($baris_data['file']){ ?>
                                  <img src="images/pesan/<?=$baris_data['file']?>" class="img-responsive" /><?PHP
                              }
                              ?>
							  <span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
						  </div>
					  </div><?PHP
				  }elseif($baris_data[pengirim]==$_GET['username']){ ?>
					  <div class="message">
						  <a class="message-img" href="<?=$baris_data[file]?>" target="_blank" title="Download File"><img src="images/pesan/<?=$baris_data[file]?>" alt=""></a>
						  <div class="message-body">
							  <?php echo $baris_data[pesan];?>
							  <?PHP
                              if($baris_data['file']){ ?>
                                  <img src="images/pesan/<?=$baris_data['file']?>" class="img-responsive" /><?PHP
                              }
                              ?>
							  <span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
						  </div>
					  </div><?PHP
				  }
              } ?>  
              </div>
          </li>
          </ul>
</div>
</div>
<iframe id="frameunggah" name="frameunggah" style="display:none"></iframe>
<div id="output"></div>
</div>