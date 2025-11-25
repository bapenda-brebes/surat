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
			
			$SQL = mysqli_query($con, "SELECT * FROM tb_kantor WHERE nokantor='".$_POST['nokantor']."'");
			$return = mysqli_fetch_array($SQL,MYSQLI_ASSOC);
			echo json_encode($return);
			break;
		
		//Tambah Data	
		case "new":
			$SQL = mysqli_query($con, 
									"INSERT INTO tb_kantor SET 
										nokantor='',
										nmkantor='".$_POST['nmkantor']."', 
										alamat='".$_POST['alamat']."', 
										kodepos='".$_POST['kodepos']."'
								");
			if($SQL){
				echo json_encode("OK");
			}
			break;
			
		//Edit Data	
		case "edit":
			$SQL = mysqli_query($con, 
									"UPDATE tb_kantor SET 
										nmkantor='".$_POST['nmkantor']."',									
										alamat='".$_POST['alamat']."',
										kodepos='".$_POST['kodepos']."'
									WHERE nokantor='".$_POST['nokantor']."'
								");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
			
		//Hapus Data	
		case "delete":
			
			$SQL = mysqli_query($con, "DELETE FROM tb_kantor WHERE nokantor='".$_POST['nokantor']."'");
			if($SQL){
				echo json_encode("OK");
			}			
			break;
	} 
	
?>
