<?php 
$aa=$_POST['username'];
$ab=$_POST['password1'];
$ac=$_POST['password2'];
$ad=$_POST['kode_user'];
?>
<?php
$input=mysqli_query($GLOBALS["___mysqli_ston"], "update userbkd set password=md5('$ac') where kode_user='$ad'") or die (mysqli_error($GLOBALS["___mysqli_ston"]));
if ($input){
echo "<script>alert('Password Anda Berhasil Diupdate, Silahkan Login Kembali .... !!!')</script>";
echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=logout.php\">");
}
?>
