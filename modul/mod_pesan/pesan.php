<?PHP
include('../../koneksi.php');
include('../../fungsi.php');
//Scroll
$baca=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM eps_pesan where baca='0' AND penerima='".$_GET['pengirim']."'"));
if($baca>0){ ?>
    <script type="text/javascript">
        var textarea = document.getElementById('chat');
		textarea.scrollTop = textarea.scrollHeight;
	</script>
    <?PHP
	mysqli_query($GLOBALS["___mysqli_ston"], "UPDATE eps_pesan SET baca=1 where pengirim='".$_GET['pengirim']."' AND penerima='".$_GET['penerima']."' OR pengirim='".$_GET['penerima']."' AND penerima='".$_GET['pengirim']."'");
}


if($_GET['pesan']){
	mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO eps_pesan VALUES ('', '".$_GET['pengirim']."', '".$_GET['penerima']."', '".date('Ymd')."', '".date('Ymd')."', '".date('H:mm:ss')."', '".$_GET['pesan']."', '','')"); ?>
    <script type="text/javascript">
        var textarea = document.getElementById('chat');
		textarea.scrollTop = textarea.scrollHeight;
	</script>
    <?PHP
}
$hasil=mysqli_query($GLOBALS["___mysqli_ston"], "select * FROM eps_pesan where pengirim='".$_GET['pengirim']."' AND penerima='".$_GET['penerima']."' OR pengirim='".$_GET['penerima']."' AND penerima='".$_GET['pengirim']."' order by kdkomen asc");
if(!$_SESSION['kode_user']){
?>
<?PHP
}
print_r($_GET);
print_r($_FILES);
while($baris_data=mysqli_fetch_array($hasil)){
	if($baris_data[pengirim]==$_GET['pengirim']){	?>
		<div class="message reversed">
			<a class="message-img" href="#"><img src="<?=$baris_data[file]?>" alt=""></a>
			<div class="message-body">
				<?php echo $baris_data[pesan];?>ss<?=$baris_data['file']?>
                <img src="../../images/pesan/<?=$baris_data['file']?>" alt="">ss
				<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
			</div>
		</div><?PHP
	}elseif($baris_data[pengirim]==$_GET['penerima']){ ?>
		<div class="message">
			<a class="message-img" href="<?=$baris_data[file]?>" target="_blank" title="Download File"><img src="<?=$baris_data[file]?>" alt=""></a>
			<div class="message-body">
				<?php echo $baris_data[pesan];?>ss<?=$baris_data['file']?>
                <img src="../../images/pesan/<?=$baris_data['file']?>" alt="">ss
				<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
			</div>
		</div><?PHP
	}
	/*
		if($_SESSION['userkgb']=="admin"){
		if($baris_data[pengirim]=="admin"){	?>
			<div class="message reversed">
				<a class="message-img" href="#"><img src="<?=$baris_data[file]?>" alt=""></a>
				<div class="message-body">
					<?php echo $baris_data[pesan];?>
					<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
				</div>
			</div><?PHP
		}elseif($baris_data[pengirim]=="bkd"){ ?>
			<div class="message">
				<a class="message-img" href="<?=$baris_data[file]?>" target="_blank" title="Download File"><img src="<?=$baris_data[file]?>" alt=""></a>
				<div class="message-body">
					<?php echo $baris_data[pesan];?>
					<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
				</div>
			</div><?PHP
		}
	}else{
		if($baris_data[pengirim]=="bkd"){	?>
			<div class="message reversed">
				<a class="message-img" href="#"><img src="<?=$baris_data[file]?>" alt=""></a>
				<div class="message-body">
					<?php echo $baris_data[pesan];?>
					<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
				</div>
			</div><?PHP
		}elseif($baris_data[pengirim]=="admin"){ ?>
			<div class="message">
				<a class="message-img" href="<?=$baris_data[file]?>" target="_blank" title="Download File"><img src="<?=$baris_data[file]?>" alt=""></a>
				<div class="message-body">
					<?php echo $baris_data[pesan];?>
					<span class="attribution"><?=tgl_indonesia($baris_data[tglpesan])?>, <?=$baris_data[waktupesan]?></span>
				</div>
			</div><?PHP
		}
	}
	*/
}
?>