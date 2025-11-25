<?php
	//Connection Database
require_once'../../koneksi.php';

$nip=$_POST['nip'];
function formatBytes($bytes, $precision = 2) { 
    $units = array('B', 'KB', 'MB', 'GB', 'TB'); 

    $bytes = max($bytes, 0); 
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
    $pow = min($pow, count($units) - 1); 

    $bytes /= pow(1024, $pow); 

    return round($bytes, $precision) . ' ' . $units[$pow]; 
} 
?>
<?php	
				$allowed_ext	= array('doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'rar', 'zip', 'jpg', 'gif', 'png');
				$file_name		= $_FILES['file']['name'];
				$file_ext		= strtolower(end(explode('.', $file_name)));
				$file_size		= $_FILES['file']['size'];
				$file_tmp		= $_FILES['file']['tmp_name'];
				
				$nama			= $_POST['namafile'].$nip;
				$uploaddir='./file_scan/'.$nip.'/';
				$alamatfile=$uploaddir.$file_name;
				$location = 'file_scan/'.$nip.'/'.$file_name;


				//if(in_array($file_ext, $allowed_ext) === true){
					//if($file_size < 1044070){
						//move_uploaded_file($file_tmp, $alamatfile);
						if(move_uploaded_file($_FILES['file']['tmp_name'], $location)){
						$in = mysqli_query($con, "INSERT INTO tb_file (nourut, nip, namafile, bentuk, size, hasilgambar) VALUES('', '".$nip."', '".$nama."', '".$file_ext."', '".$file_size."', '".$alamatfile."')");
						}
					//}
				//}

?>
