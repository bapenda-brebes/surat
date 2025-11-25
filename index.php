<?php
require_once 'koneksi.php';
$hari = array("Minggu","Senin","Selasa","Rabu","Kamis","Jum'at","Sabtu");
$bulan = array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
if(isset($_POST['username']) && isset($_POST['password'])){
	//session_start();
	//include('koneksi.php');
	function anti_injection($data){
		$filter = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], stripslashes(strip_tags(htmlspecialchars($data,ENT_QUOTES))));
		return $filter;
	}
	
	$username = anti_injection($_POST['username']);
	$pass     = anti_injection($_POST['password']);
	
	// pastikan username dan password adalah berupa huruf atau angka.
	if (!ctype_alnum($username) OR !ctype_alnum($pass)){
		echo"Sekarang loginnya tidak bisa di injeksi lho.<br />";
		echo"<a href='index.php' style='color:#265180'><b>ULANGI LAGI</b></a></center>";
	}else{
		$select_userbkd="SELECT * FROM userbkd WHERE username='$username' AND password=md5('$pass')";
		$query_userbkd=mysqli_query($GLOBALS["___mysqli_ston"], $select_userbkd);
		$jumlah_userbkd=mysqli_num_rows($query_userbkd);
		$array_userbkd=mysqli_fetch_array($query_userbkd);
		// Apabila username dan password ditemukan
		if ($jumlah_userbkd > 0){
			//Cari Hak Akses
			//$_SESSION['kode_user'] = $array_userbkd['kode_user'];
			$_SESSION['userkgb'] = $array_userbkd['username'];
			$_SESSION['passkgb'] = $array_userbkd['password'];
			$_SESSION['nama']		= $array_userbkd['nama'];
			//$_SESSION['email']		= $array_userbkd['email'];
			//$_SESSION['handphone'] 	= $array_userbkd['hp'];
			
			$sid = session_id();
			header("location:media.php?modul=arsip&file=prosesskpd");
		}else{
			echo "<link href='style.css' rel=stylesheet type=text/css>";
			echo "<center>LOGIN GAGAL! <br>
					Username atau Password Anda tidak benar.<br>
					Atau account Anda sedang diblokir.<br>";
			echo "<a href='index.php' style='color:#265180'><b>ULANGI LAGI</b></a></center>";
		}		
	}
}else{?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>e-Pengurusan Surat</title>
   	<link rel="shortcut icon" href="brebes.png" />
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.4 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/css2/style.css" type="text/css" media="screen" />
<link rel='stylesheet' id='default-css'  href='css/css2/default.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='enigma-theme-css'  href='css/css2/enigma-theme.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='media-responsive-css'  href='css/css2/media-responsive.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='animations-css'  href='css/css2/animations.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='theme-animtae-css'  href='css/css2/theme-animtae.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='font-awesome-css'  href='css/css2/font-awesome-4.3.0/css/font-awesome.css?ver=4.3.1' type='text/css' media='all' />
<link rel='stylesheet' id='photobox-css'  href='css/css2/photobox.css?ver=4.3.1' type='text/css' media='all' />
<script type='text/javascript' src='js/js2/jquery/jquery.js?ver=1.11.3'></script>
<script type='text/javascript' src='js/js2/jquery/jquery-migrate.min.js?ver=1.2.1'></script>
<script type='text/javascript' src='js/js2/menu.js?ver=4.3.1'></script>
<script type='text/javascript' src='js/js2/bootstrap.js?ver=4.3.1'></script>
<script type='text/javascript' src='js/js2/enigma_theme_script.js?ver=4.3.1'></script>
<script type='text/javascript' src='js/js2/carouFredSel-6.2.1/jquery.carouFredSel-6.2.1.js?ver=4.3.1'></script>
<script type='text/javascript' src='js/js2/carouFredSel-6.2.1/caroufredsel-element.js?ver=4.3.1'></script>
<script type='text/javascript' src='js/js2/jquery.photobox.js?ver=4.3.1'></script>
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	  <script>
          function validasiLogin(form){
            if (form.username.value == ""){
                $("#divusername").addClass("has-error");
                $("#username").popover('show');
                form.username.focus();
                return (false);
            }else{
                $("#username").popover('hide');
                $("#divusername").removeClass("has-error"); 
            }
            if (form.password.value == ""){
                $("#divpassword").addClass("has-error");
                $("#password").popover('show');
                form.password.focus();
                return (false);
            }else{
                $("#password").popover('hide');
                $("#divpassword").removeClass("has-error");
            }
			return (true);
          }
      </script>

  </head>
<br />  
<body class="login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="#"><b></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
            <center><img src='img/logo2.jpg'></center><br>
            <span class='username'>
              <center><div style="font-size:17px; color:#F00">e-Pengurusan Surat</div>
              <div style="font-size:20px">BADAN PENDAPATAN DAERAH<BR>KABUPATEN BREBES</div></center>
            </span><br>
            <center><strong>Brebes, <?php echo date("j")." ".$bulan[date("n")]." ".date("Y");?></strong></center><br>
         <form role="form" method="post" enctype="multipart/form-data" onSubmit="return validasiLogin(this)">
          <div class="form-group has-feedback">
            <input type="text" class="form-control" placeholder="Username" id="username" name="username" autocomplete="off" autofocus/>
            <span class="glyphicon glyphicon-user form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Password" id="password" name="password"/>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>          
          <div class="row">
            <div class="col-xs-8">    
              <div class="checkbox icheck">
                <label>
                  <input type="checkbox"> Remember Me
                </label>
              </div>                        
            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="submit" class="btn btn-info btn-block btn-flat">Login</button>
            </div><!-- /.col -->
          </div>
        </form>
		  <div class="social-auth-links text-center">
          </div><!-- /.social-auth-links -->
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- jQuery 2.1.4 -->
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
	<script type='text/javascript' src='js/js2/enigma-footer-script.js?ver=4.3.1'></script>
    <script type='text/javascript' src='js/js2/waypoints.js?ver=4.3.1'></script>
    <script type='text/javascript' src='js/js2/scroll.js?ver=4.3.1'></script>	<script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>
  </body>
</html>
<?php } ?>