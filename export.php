<?php
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost", "binpeg", "binpeg"));
mysqli_select_db($GLOBALS["___mysqli_ston"], simpeg);
$kode_user=$_POST['kode_user'];
$akses=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from users where kode_user='$kode_user'"));
$akses2=substr($akses['kdlokasi'],0,2);
$export = mysqli_query($GLOBALS["___mysqli_ston"], "select * from eps_mastfip where A_01='$akses2' and B_08<>'3'");
$fields = (($___mysqli_tmp = mysqli_num_fields($export)) ? $___mysqli_tmp : false);
$header = '';
$data   = '';
for ($i = 0; $i < $fields; $i++) {
  $header .= ((($___mysqli_tmp = mysqli_fetch_field_direct($export,  $i)->name) && (!is_null($___mysqli_tmp))) ? $___mysqli_tmp : false) . "\t";
}
while($row = mysqli_fetch_row($export)) {
 $line = '';
 foreach($row as $value) {
  if ((!isset($value)) OR ($value == "")) {
   $value = "\t";
  } else {/*CODENOL.BLOGSPOT.COM */
   $value = str_replace('"', '""', $value);
   $value = '"' . $value . '"' . "\t";
  }
  $line .= $value;
 }
 $data .= trim($line)."\n";
}
$data = str_replace("\r","",$data);
if ($data == "") {
 $data = "n(0) record found!\n";
}
$tanggal=date("Ymd");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=Nama_File_Export_".$tanggal."..xls");
header("Pragma: no-cache");
header("Expires: 0");
print "$header\n$data";
?>
