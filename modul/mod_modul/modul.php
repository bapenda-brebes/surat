<div class="box box-warning">
  <div class="box-body">
       <table id="example2"  cellpadding="0" cellspacing="0" border="0" class="display" width="100%">
          <thead><tr><th>No</th><th class="col-md-2">Aksi</th><th>Kode Modul</th><th>Nama Modul</th><th>URL SEO</th><th>Folder</th></tr></thead>
          <tbody>
          <?PHP 
          $select_modul=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM eps_modul"); 
          $jumlah_modul=mysqli_num_rows($select_modul);
          if($jumlah_modul==0){ ?>
              <tr><td colspan="6"></td></tr>
          <?PHP
          }else{
              $satu=1;
              while($modul=mysqli_fetch_array($select_modul)){ ?>
                  <tr><td><?php echo $satu; ?></td><td><center>
                  <a href="?modul=modul&file=akses_modul&akses_modul=<?php echo $modul['url_seo']; ?>" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></a>
                  <button type="button" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></button>
                  <button type="button" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                  </center>
                  </td><td><?php echo $modul['kode_modul']; ?></td><td><?php echo $modul['nama_modul']; ?></td><td><?php echo $modul['url_seo']; ?></td><td><?php echo $modul['folder']; ?></td></tr>
                  <?PHP
                  $satu++;
              }
          }
          ?>
          </tbody>
          </table>
	</div>
</div>              