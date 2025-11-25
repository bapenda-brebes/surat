<div class="page-container">
	<div class="sidebar">
		<div class="sidebar-content">
			<ul class="navigation">
				<?php
                include "configurasi/koneksi.php";
                if ($_SESSION[leveluser]=='admin'){
                  $sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from modul order by urutan");
                }
                else{
                  $sql=mysqli_query($GLOBALS["___mysqli_ston"], "select * from modul where status='user' and aktif='Y' order by urutan"); 
                } 
                while ($m=mysqli_fetch_array($sql)){  
				if ($m[nama_modul]=="BERKALA") 
                  echo "<li><a href='$m[link]'><span>$m[nama_modul]</span> <i class='icon-book'></i></a></li>";
				elseif ($m[nama_modul]=="AAAA")
                  echo "<li><a href='$m[link]'><span>$m[nama_modul]</span> <i class='icon-cogs'></i></a></li>";
				elseif ($m[nama_modul]=="PENGANGKATAN PNS")
                  echo "<li><a href='$m[link]'><span>$m[nama_modul]</span> <i class='icon-trophy-star'></i></a></li>";
				elseif ($m[nama_modul]=="IJIN BELAJAR")
                  echo "<li><a href='$m[link]'><span>$m[nama_modul]</span> <i class='icon-target'></i></a></li>";
				elseif ($m[nama_modul]=="DIKLAT STRUKTURAL")
                  echo "<li><a href='$m[link]'><span>$m[nama_modul]</span> <i class='icon-users'></i></a></li>";
				}
                ?>
			</ul>
		</div>
	</div>
</div>
