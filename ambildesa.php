<script type="text/javascript">
var htmlobjek;
$(document).ready(function(){
$("#masakerja").change(function(){
var masakerja = $("#masakerja").val();
$.ajax({
url: "ambilmsk.php",
data: "masakerja="+masakerja+"&kec="+<?=$_GET['kec']?>,
cache: false,
success: function(msg){
$("#rw").html(msg);
}
});
});
}); 
</script>
<select name="masakerja" id="masakerja" class="form-control" required="required" autofocus="autofocus">
<?php
//print_r($_GET);
($GLOBALS["___mysqli_ston"] = mysqli_connect("localhost", "binpeg", "binpeg"));
mysqli_select_db($GLOBALS["___mysqli_ston"], simpeg);
$kec = $_GET['kec'];
//$desa = $_GET['desa'];
$desa1 = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tabgaji WHERE PKT='$kec'");
	echo "<option>-- Pilih Desa --</option>";
	while($k = mysqli_fetch_array($desa1)){
	echo "<option value=\"".$k['MSK']."\">".$k['MSK']."</option>\n";
	}
?>
</select>