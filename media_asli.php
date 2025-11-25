<?php
	include('koneksi.php');
	include('fungsi.php');
	//print_r($_SESSION);
/*if(!$_SESSION['login'] && !$_SESSION['username'] && !$_SESSION['nama'] && !$_SESSION['login_terakhir']){
	//header('location:index.php');
}*/
if (empty($_SESSION['userkgb']) AND empty($_SESSION['passkgb'])){
    echo "<link href='style.css' rel='stylesheet' type='text/css'>
    <center>Untuk mengakses modul, Anda harus login <br>";
    echo"<a href='index.php' style='color:#265180'><b>LOGIN</b></a></center>";
}else{
?>
          <?PHP
		  $select_userbkd="SELECT *FROM userbkd WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
		  $query_userbkd=mysqli_query($GLOBALS["___mysqli_ston"], $select_userbkd);
		  $jumlah_userbkd=mysqli_num_rows($query_userbkd);
		  $array_users=mysqli_fetch_array($query_userbkd);
		  if($jumlah_userbkd > 0 ){
			  $data_pengguna="SELAMAT DATANG ADMINISTRATOR ".$array_users[nama];
		  }else{
			  $select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
			  $query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
			  $array_users=mysqli_fetch_array($query_users);
			  $jumlah_users=mysqli_num_rows($query_users); 
			  $array_desa=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_tablok WHERE KD='$array_users[kdlokasi]'"));
			  if($array_users['kdlokasi']){
				  $data_pengguna="SELAMAT DATANG ADMINISTRATOR SKPD ".$array_desa['NM'];
		  }
		  }
		  ?>
<!DOCTYPE html>
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>KGB Pemda Brebes</title>
<link rel="shortcut icon" href="podcast.png" />
<!-- Bootstrap -->
<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="css/londinium-theme.css" rel="stylesheet" type="text/css">
<link href="css/styles.css" rel="stylesheet" type="text/css">
<link href="css/icons.css" rel="stylesheet" type="text/css">
<link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&amp;subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">

<script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/jquery-ui.min.js"></script>

<script type="text/javascript" src="js/plugins/charts/sparkline.min.js"></script>

<script type="text/javascript" src="js/plugins/forms/uniform.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/select2.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/inputmask.js"></script>
<script type="text/javascript" src="js/plugins/forms/autosize.js"></script>
<script type="text/javascript" src="js/plugins/forms/inputlimit.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/listbox.js"></script>
<script type="text/javascript" src="js/plugins/forms/multiselect.js"></script>
<script type="text/javascript" src="js/plugins/forms/validate.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/tags.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/switch.min.js"></script>

<script type="text/javascript" src="js/plugins/forms/uploader/plupload.full.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/uploader/plupload.queue.min.js"></script>

<script type="text/javascript" src="js/plugins/forms/wysihtml5/wysihtml5.min.js"></script>
<script type="text/javascript" src="js/plugins/forms/wysihtml5/toolbar.js"></script>

<script type="text/javascript" src="js/plugins/interface/daterangepicker.js"></script>
<script type="text/javascript" src="js/plugins/interface/fancybox.min.js"></script>
<script type="text/javascript" src="js/plugins/interface/moment.js"></script>
<script type="text/javascript" src="js/plugins/interface/jgrowl.min.js"></script>
<script type="text/javascript" src="js/plugins/interface/datatables.min.js"></script>
<script type="text/javascript" src="js/plugins/interface/colorpicker.js"></script>
<script type="text/javascript" src="js/plugins/interface/fullcalendar.min.js"></script>
<script type="text/javascript" src="js/plugins/interface/timepicker.min.js"></script>

<script type="text/javascript" src="js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/application.js"></script>
<script type="text/javascript">
		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#kec").change(function(){
		var pangkat = $("#pangkat").val();
		var kec = $("#kec").val();
		$.ajax({
		url: "modul/mod_berkala/ambildesa.php",
		data: "pangkat="+pangkat+"&kec="+kec,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#desa").html(msg);
		}
		});
		});
		});

		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#level").change(function(){
		var level = $("#level").val();
		$.ajax({
		url: "modul/mod_berkala/ambil.php",
		data: "level="+level,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#desa1").html(msg);
		}
		});
		});
		});

		$(function () {
			$('#areaKlik').klikanan({
				speed: 400,
				overlay: false
			});
		});

 $(function(){  
   $.contextMenu({  
     selector: '.context-menu-one',   
     callback: function(key, options) {  
       var m = "clicked: " + key;  
       window.console && console.log(m) || alert(m);   
     },  
     items: {  
       "edit": {name: "Edit", icon: "edit"},  
       "cut": {name: "Cut", icon: "cut"},  
       "copy": {name: "Copy", icon: "copy"},  
       "paste": {name: "Paste", icon: "paste"},  
       "delete": {name: "Delete", icon: "delete"},  
       "sep1": "---------",  
       "quit": {name: "Quit", icon: "quit"}  
     }  
   });  
   $('.context-menu-one').on('click', function(e){  
     console.log('clicked', this);  
   })  
 });  
</script>
</head>

<body>

	<!-- Navbar -->
	<div class="navbar navbar-inverse navbar-fixed-top">
		<div class="navbar-header">
			<a class="navbar-brand" href="#"></a>
			<a class="sidebar-toggle"><i class="icon-paragraph-justify2"></i></a>
			<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-icons">
				<span class="sr-only">Toggle navbar</span>
				<i class="icon-grid3"></i>
			</button>
			<button type="button" class="navbar-toggle offcanvas">
				<span class="sr-only">Toggle navigation</span>
				<i class="icon-paragraph-justify2"></i>
			</button>
		</div>
        <div class="nav navbar-nav navbar-left collapse" id="navbar-text">
            <p class="navbar-text"><i class="icon-users"></i> <?=$data_pengguna?></p>
        </div>

		<ul class="nav navbar-nav navbar-right collapse" id="navbar-icons">
			<li class="user dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown">
					<span><font face="Lucida Console, Monaco, monospace" size="+1">Exit Program </font><i class="icon-redo2"></i></span>
				</a>
				<ul class="dropdown-menu dropdown-menu-right icons-right">
					<li><a href="?file=profil"><i class="icon-user"></i> Profile</a></li>
					<?PHP if(!$_SESSION['kode_user']){ ?>
					<li><a href="?file=data-pengguna"><i class="icon-user"></i> Data Pengguna</a></li>
		            <?PHP } ?>                
					<li><a href="logout.php"><i class="icon-exit"></i> Logout</a></li>
				</ul>
			</li>
		</ul>
	</div>
	<!-- /navbar -->


	<!-- Page container -->
 	<div class="page-container">


		<!-- Sidebar -->
		<div class="sidebar">
			<div class="sidebar-content">

				<!-- User dropdown -->
	
				<!-- /user dropdown -->


				<!-- Main navigation -->
				<ul class="navigation">
					<li>
						<a href="#"><span>Form components</span> <i class="icon-paragraph-justify2"></i></a>
						<ul>
							<li><a href="form_components.html">Form components</a></li>
							<li><a href="form_layouts.html">Form layouts</a></li>
							<li><a href="form_grid.html">Inputs grid</a></li>
							<li><a href="wysiwyg.html">WYSIWYG editor</a></li>
							<li><a href="validation.html">Validation</a></li>
							<li class="active"><a href="file_uploader.html">Multiple file uploader</a></li>
							<li><a href="form_snippets.html">Form snippets</a></li>
						</ul>
					</li>
					<li><a href="#"><span>DAFTAR MENU</span></a></li>
                        <li><a href="#"><span>PROSES SK BERKALA</span> <i class="icon-cogs"></i></a>
                            <ul>
								<?PHP if(!$_SESSION['kode_user']){ ?>
                                <li><a href="?file=admin">DAFTAR ADMIN</a></li>
                                <li><a href="?file=user">DAFTAR USER</a></li>
					            <?PHP } ?>                
                                <li><a href="?file=usulkgb">USUL BARU KGB</a></li>
                            </ul>
                        </li>    
                        <li><a href="#"><span>PROSES IJIN BELAJAR</span> <i class="icon-users"></i></a></li>
                        <li><a href="#"><span>PROSES SK FUNGSIONAL</span> <i class="icon-certificate"></i></a>
 						<li><a href="#"><span>KOMENTAR ANDA</span> <i class="icon-copy"></i></a>
						<ul>
							<li><a href="?file=komen">KOMEN ANDA</a></li>
							<li><a href="?file=alamat">EDIT ALAMAT</a></li>
							<li><a href="?file=upload">UPLOAD</a></li>
							<li><a href="logout.php">LOGOUT<span class="label label-danger">Exit</span></a></li>
						</ul>
					</li>
				</ul>
				<!-- /main navigation -->
				
			</div>
		</div>
        <!--kurang 1-->
		<!-- /sidebar -->

<br />
<br />
		<!-- Page content -->
	 	<div class="page-content">
			<!-- Page header -->
			<div class="page-header">
				<div class="page-title">
					<h3>Aplikasi Kenaikan SKGB</h3>
				</div>
				<div id="reportrange" class="range">
					<div class="visible-xs header-element-toggle">
						<a class="btn btn-primary btn-icon"><i class="icon-calendar"></i></a>
					</div>
					<div class="date-range"></div>
					<span class="label label-danger">9</span>
				</div>
			</div>
			<ul class="info-blocks">
				<li class="bg-info">
					<div class="top-info">
						<a href="#"></a>
					</div>
					<a href="?file=admin"><i class="icon-spinner7 spin form-control-feedback"></i></a>
					<span class="bottom-info bg-primary">Alamat SKPD</span>
				</li>
				<li class="bg-primary">
					<div class="top-info">
						<a href="#"></a>
					</div>
					<a href="?file=admin"><i class="icon-user-plus3"></i></a>
					<span class="bottom-info bg-danger">Daftar Admin</span>
				</li>
				<li class="bg-success">
					<div class="top-info">
						<a href="?file=user"></a>
					</div>
					<a href="?file=user"><i class="icon-user-plus"></i></a>
					<span class="bottom-info bg-primary">Daftar User</span>
				</li>
				<li class="bg-danger">
					<div class="top-info">
						<a href="#"></a>
					</div>
					<a href="?file=user"><i class="icon-cogs"></i></i></a>
					<span class="bottom-info bg-primary"> Usul Baru KGB</span>
				</li>
				<li class="bg-warning">
					<div class="top-info">
						<a href="#"></a>
					</div>
					<a href="?file=user"><i class="icon-google-plus2"></i></i></a>
					<span class="bottom-info bg-primary">Comment</span>
				</li>
				<li class="bg-primary">
					<div class="top-info">
						<a href="#"></a>
					</div>
					<a href="?file=user"><i class="icon-exit2"></i></i></a>
					<span class="bottom-info bg-danger">Exit Program</span>
				</li>
			</ul>
			<!-- /info blocks -->
<?php
//print_r($_GET);
if(!empty($_GET[file])){
	if(file_exists("modul/mod_berkala/$_GET[file].php")) {
		include("modul/mod_berkala/$_GET[file].php");
	}else{
		echo "<h2>Error !<br/>Halaman tidak ditemukan !</h2>";
	}
}
?>
	        <!-- Footer -->
	        <div class="footer clearfix">
		        <div class="pull-left">&copy; 2015. by Badan Kepegawaian Daerah Kabupaten Brebes</div>
	        	<div class="pull-right icons-group">
	        		<a href="#"><i class="icon-screen2"></i></a>
	        		<a href="#"><i class="icon-balance"></i></a>
	        		<a href="#"><i class="icon-cog3 spin form-control-feedback"></i></a>
	        	</div>
	        </div>
	        <!-- /footer -->


		</div>
		<!-- /page content -->


	</div>
	<!-- /page container -->

</body>
</html>
<?PHP
}
?>
