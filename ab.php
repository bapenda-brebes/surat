<?
    $dbserver="localhost";
    $dbusername="binpeg";
    $dbpassword="binpeg";
    $dbname="simpeg";
    mysql_connect($dbserver,$dbusername,$dbpassword) or die(mysql_error());
    mysql_select_db($dbname) or die (mysql_error());
print_r($_POST);
$url="file=$_POST[file]&kolok=$_GET[kolok]";
$kolok=$lokasi_array[KOLOK];
//while($kolok2=$kolok){
echo $url;
//}
//$sql_simpan=mysql_query("insert into eps_users values ('".$_POST['kolok']."')") ;
?>
