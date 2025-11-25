<?php
	//Connection Database
require_once'koneksi.php';

$namasurat=$_POST['namasurat'];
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
				$allowed_ext	= array('pdf');
				$file_name		= $_FILES['file']['name'];
				$file_ext		= strtolower(end(explode('.', $file_name)));
				$file_size		= $_FILES['file']['size'];
				$file_tmp		= $_FILES['file']['tmp_name'];
				
				$nama			= $_POST['namasurat'];
				$uploaddir='./file_scan/'.$namasurat.'/';
				$alamatfile=$uploaddir.$file_name;
				$location = 'file_scan/'.$nama;


				if(in_array($file_ext, $allowed_ext) === true){
					if($file_size <= 200000){
						//move_uploaded_file($file_tmp, $alamatfile);
						if(move_uploaded_file($_FILES['file']['tmp_name'], $location)){
						$in = mysqli_query($con, "INSERT INTO tb_file (nourut, namasurat, hasilgambar) VALUES('', '".$namasurat."', './".$location."')");
						}
					}
				}

?>
