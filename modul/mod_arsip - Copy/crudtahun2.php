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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_tahun2 WHERE notahun='".$_POST['notahun']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_tahun2 SET 
										notahun='',
										tahun='".$_POST['tahun']."', 
										mulaino='".$_POST['mulaino']."'
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_tahun2 SET 
										tahun='".$_POST['tahun']."',									
										mulaino='".$_POST['mulaino']."'
									WHERE notahun='".$_POST['notahun']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_tahun2 WHERE notahun='".$_POST['notahun']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
