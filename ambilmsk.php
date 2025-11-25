<?php
//print_r($_GET);
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost", "binpeg", "binpeg"));
mysqli_select_db($GLOBALS["___mysqli_ston"], simpeg);
//print_r($_GET);
$kec = $_GET['kec'];
$msk = $_GET['masakerja'];
$desa2 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabgaji WHERE MSK='$msk' and PKT='$kec'");
$k = mysqli_fetch_array($desa2); ?>
<input type="text" class="form-control" value="<?=$k['GJ']?>">
<?PHP
//echo"SELECT * FROM eps_tabgaji WHERE MSK='$msk' and PKT='$kec'";