<?php
	//Connection Database
	require_once'../../koneksi.php';
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to mysql: " . mysqli_connect_error();
	}
	
	switch ($_POST['type']) {
		
		//Tampilkan Data 
		case "get":
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_skpd WHERE kodeskpd='".$_POST['kodeskpd']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$ceklokasi=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tb_skpd WHERE skpd='".$_POST['skpd']."'"));
			if($ceklokasi==0){
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_skpd SET 
										kodeskpd='', 
										skpd='".$_POST['skpd']."'
								");
			}else{
			/*echo "<script>alert(\"Data Sudah Ada\")</script>";*/
				//alert ('Nama SKPD Sudah Ada');
				$SQL = mysqli_query($con, "select * FROM tb_skpd where skpd='".$_POST['skpd']."'");
			}
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_skpd SET 
										skpd='".$_POST['skpd']."'
									WHERE kodeskpd='".$_POST['kodeskpd']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_skpd WHERE kodeskpd='".$_POST['kodeskpd']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
