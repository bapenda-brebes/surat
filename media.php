<?php
require_once 'koneksi.php';
require_once 'fungsi.php';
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
			  $data_pengguna=$array_users['nama'];
		  }else{
		  }
		  ?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>e-Pengurusan Surat</title>
    
	<link rel="shortcut icon" href="brebes.png" />
    
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="dist/css/jquery.dataTables.min.css">    
    <!-- Optional theme -->
    <link rel="stylesheet" href="dist/css/bootstrap-theme.min.css">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap core CSS -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="css/sourcesans.css" rel="stylesheet" type="text/css" />
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <!-- Select2 -->
    <link rel="stylesheet" href="plugins/select2/select2.min.css">
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="plugins/datatables/dataTables.responsive.css">

    <!-- Morris chart -->
    <link rel="stylesheet" href="plugins/morris/morris.css">
    <!-- jvectormap -->
    <link rel="stylesheet" href="plugins/jvectormap/jquery-jvectormap-1.2.2.css">
    <link href="plugins/datepicker/datepicker3.css" rel="stylesheet"/>
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- iCheck for checkboxes and radio inputs 
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" /> -->
    <!-- Bootstrap Color Picker -->
    <link href="plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet"/>
    <!-- Bootstrap time Picker -->
    <link href="plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet"/>
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="plugins/iCheck/all.css">
    <!-- Theme style
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" /> -->
    <link rel="stylesheet" href="plugins/pace-progress/themes/purple/pace-theme-loading-bar.css">
    <script src="js/jquery.min.js"></script>
	<script src="js/jquery-1.4.js"></script>
	<script type="text/javascript">

		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#jaga").change(function(){
		var jaga = $("#jaga").val();
		//var kd_fakultas = $("#kd_fakultas").val();
		$.ajax({
		url: "modul/mod_jaga/jaga.php",
		data: "jaga="+jaga,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#jaga1").html(msg);
		}
		});
		});
		});		
		
		var htmlobjek;
		$(document).ready(function(){
		//apabila terjadi event onchange terhadap object <select id=propinsi>
		$("#jaga1").change(function(){
		var jaga1 = $("#jaga1").val();
		$.ajax({
		url: "modul/mod_jaga/ambildesa.php",
		data: "jaga1="+jaga1,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#desa").html(msg);
		}
		});
		});
		});
		
</script>
    <style>
      .color-palette {
        height: 35px;
        line-height: 35px;
        text-align: center;
      }
      .color-palette-set {
        margin-bottom: 15px;
      }
      .color-palette span {
        display: none;
        font-size: 12px;
      }
      .color-palette:hover span {
        display: block;
      }
      .color-palette-box h4 {
        position: absolute;
        top: 100%;
        left: 25px;
        margin-top: -40px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        display: block;
        z-index: 7;
      }
    </style>
    <style type="text/css">
      /* FROM HTTP://WWW.GETBOOTSTRAP.COM
        * Glyphicons
        *
        * Special styles for displaying the icons and their classes in the docs.
        */

      .bs-glyphicons {
        padding-left: 0;
        padding-bottom: 1px;
        margin-bottom: 20px;
        list-style: none;
        overflow: hidden;
      }
      .bs-glyphicons li {
        float: left;
        width: 25%;
        height: 115px;
        padding: 10px;
        margin: 0 -1px -1px 0;
        font-size: 12px;
        line-height: 1.4;
        text-align: center;
        border: 1px solid #ddd;
      }
      .bs-glyphicons .glyphicon {
        margin-top: 5px;
        margin-bottom: 10px;
        font-size: 24px;
      }
      .bs-glyphicons .glyphicon-class {
        display: block;
        text-align: center;
        word-wrap: break-word; /* Help out IE10+ with class names */
      }
      .bs-glyphicons li:hover {
        background-color: rgba(86,61,124,.1);
      }

      @media (min-width: 768px) {
        .bs-glyphicons li {
          width: 12.5%;
        }
      }
    </style>
    <style>
      .color-palette {
        height: 35px;
        line-height: 35px;
        text-align: center;

      }
      .color-palette-set {
        margin-bottom: 15px;
      }
      .color-palette span {
        display: none;
        font-size: 12px;
      }
      .color-palette:hover span {
        display: block;
      }
      .color-palette-box h4 {
        position: absolute;
        top: 100%;
        left: 25px;
        margin-top: -40px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        display: block;    
        z-index: 7;
      }
    </style>

        <style>
            .dataTables_wrapper .dataTables_processing {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 100%;
                height: 40px;
                margin-left: -50%;
                margin-top: -25px;
                padding-top: 20px;
                text-align: center;
                font-size: 1.2em;
                color:grey;
            }
			.datepicker {
			z-index:1051 !important;
			}
       </style>
</head>
<body class="hold-transition sidebar-mini pace-green skin-yellow fixed">
    <div class="wrapper">      
      <header class="main-header">
            <!-- Logo -->
            <a href="#" class="logo">
              <!-- mini logo for sidebar mini 50x50 pixels -->
              <span class="logo-mini"></span>
              <!-- logo for regular state and mobile devices -->
              <span class="logo-lg"><img src="images/brebes2.png" style="height:23%; width:23%"><font style="font-size:16px">e-Pengurusan Surat</font></span>
            </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
              <!-- Sidebar toggle button-->
              <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </a>
            <div class="collapse navbar-collapse pull-right" id="navbar-collapse">
              <ul class="nav navbar-nav">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                      <i class="glyphicon glyphicon-user"></i> <?PHP echo $data_pengguna; ?> <span class="caret"></span>
                    </a>
                      <ul class="dropdown-menu" role="menu">
                        <li><a href="#" data-toggle="modal" data-target="#<?PHP echo $array_users['username']; ?>">Rubah Password</a></li>
                      </ul>  
                  </li>
                  <!-- Control Sidebar Toggle Button -->
                  <li>
				    <?PHP if(isset($_SESSION['kode_user'])){ ?>
                    <a href=""><i class="fa fa-home"></i> Edit SKPD</a>
                    <?php } ?>
                  </li>
                  <li>
                    <a data-toggle="modal" href="#keluar"><i class="fa fa-power-off"></i> Logout</a>
                  </li>
                </ul>
             </div>
        </nav>
      </header>

<!--modal-->
<div class="modal fade" id="<?PHP echo $array_users['username']; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"> &times;</span></button>
        EDIT PASSWORD <?PHP echo $data_pengguna; ?>
       </div> 
      <div class="modal-body">
            <form  class="form-horizontal" name="postform" id="modal" method="post" action="?modul=arsip&file=update-password">
                <input type="hidden" value="<?PHP echo $array_users['username']; ?>" name="username">
                <input type="hidden" value="<?PHP echo $array_users['kode_user']; ?>" name="kode_user">
                    <div class="row">
                            <div class="col-md-12">
                                    Password Lama
                            </div>  
                            <div class="col-md-12">    
                                <input name="password1" type="text" class="form-control input-sm" value="<?PHP echo $array_users['password']; ?>" readonly="readonly"/>
                            </div>    
                            <div class="col-md-12">
                                    Password Baru
                            </div>  
                            <div class="col-md-12">    
                                <input name="password2" type="text" class="form-control input-sm"/>
                            </div>
					</div><br />
                    <div class="row">
                            <div class="col-md-12">
                              <button type="submit" class="btn btn-success">Update</button>
                            </div>
                    </div>
			</form>
		</div>
	  </div>
	</div>
</div>

      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <!-- search form -->
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="treeview<?PHP echo($_GET['content']=="input-surat-masuk" || $_GET['content']=="edit-surat-masuk" || $_GET['content']=="rekap-surat-masuk" || $_GET['content']=="akses3" || $_GET['content']=="datapns" || $_GET['content']=="rekap-berkala")?" active":""; ?>">
              <a href="#">
                <i class="glyphicon glyphicon-envelope"></i>
                <span>Surat Masuk</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li<?PHP echo($_GET['content']=="input-surat-masuk")?" class=\"active\"":"";?>><a href="?modul=arsip&content=input-surat-masuk&file=inputsuratmasuk"><i class="fa fa-circle-o"></i> Input Surat Masuk</a></li>
                  <li<?PHP echo($_GET['content']=="edit-surat-masuk")?" class=\"active\"":"";?>><a href="?modul=arsip&content=edit-surat-masuk&file=tahun2"><i class="fa fa-circle-o"></i> Edit Surat Masuk</a></li>
                  <li<?PHP echo($_GET['content']=="rekap-surat-masuk")?" class=\"active\"":"";?>><a href="?modul=arsip&content=rekap-surat-masuk&file=tahun3"><i class="fa fa-circle-o"></i> Rekap Surat Masuk</a></li>
			  </ul>	
            </li>

            <li class="treeview<?PHP echo($_GET['content']=="input-surat-keluar" || $_GET['content']=="edit-surat-keluar" || $_GET['content']=="rekap-surat-keluar" || $_GET['content']=="ijin4" || $_GET['content']=="ijin5" || $_GET['content']=="ijin6" || $_GET['content']=="ijin6" || $_GET['content']=="ijin7" || $_GET['content']=="ijin8" || $_GET['content']=="ijin9" || $_GET['content']=="ijin10")?" active":""; ?>">
              <a href="#">
                <i class="glyphicon glyphicon-envelope"></i>
                <span>Surat Keluar</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li<?PHP echo($_GET['content']=="input-surat-keluar")?" class=\"active\"":"";?>><a href="?modul=arsip&content=input-surat-keluar&file=inputsuratkeluar"><i class="fa fa-circle-o"></i> Input Surat Keluar</a></li>
                  <li<?PHP echo($_GET['content']=="edit-surat-keluar")?" class=\"active\"":"";?>><a href="?modul=arsip&content=edit-surat-keluar&file=tahun4"><i class="fa fa-circle-o"></i> Edit Surat Keluar</a></li>
                  <li<?PHP echo($_GET['content']=="rekap-surat-keluar")?" class=\"active\"":"";?>><a href="?modul=arsip&content=rekap-surat-keluar&file=tahun5"><i class="fa fa-circle-o"></i> Rekap Surat Keluar</a></li>
                  <!--<li><a href="?modul=berkala&file=komen"><i class="fa fa-circle-o"></i> Pesan</a></li>
                  <li><a href="?modul=arsip&file=inputsuratkeluar"><i class="fa fa-circle-o"></i> Input Surat Keluar</a></li>
                  <li><a href="?modul=arsip&file=tahun4"><i class="fa fa-circle-o"></i> Edit Surat Keluar</a></li>
                  <li><a href="?modul=arsip&file=tahun5"><i class="fa fa-circle-o"></i> Rekap Surat Keluar</a></li>-->
			  </ul>	
            </li>

            <li class="treeview<?PHP echo($_GET['content']=="skpd" || $_GET['content']=="pola" || $_GET['content']=="alamat" || $_GET['content']=="awal" || $_GET['content']=="awal2" || $_GET['content']=="jabatan" || $_GET['content']=="disposisi" || $_GET['content']=="ijin7" || $_GET['content']=="ijin8" || $_GET['content']=="ijin9" || $_GET['content']=="ijin10")?" active":""; ?>">
              <a href="">
                <i class="fa fa-check-square-o"></i>
                <span>Tools</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li<?PHP echo($_GET['content']=="skpd")?" class=\"active\"":"";?>><a href="?modul=arsip&content=skpd&file=proses"><i class="fa fa-circle-o"></i> Daftar SKPD</a></li>
                  <li<?PHP echo($_GET['content']=="pola")?" class=\"active\"":"";?>><a href="?modul=arsip&content=pola&file=proses2"><i class="fa fa-circle-o"></i> Daftar Pola Klasifikasi</a></li>
                  <li<?PHP echo($_GET['content']=="alamat")?" class=\"active\"":"";?>><a href="?modul=arsip&content=alamat&file=prosesskpd"><i class="fa fa-circle-o"></i> Alamat SKPD</a></li>
                  <li<?PHP echo($_GET['content']=="awal")?" class=\"active\"":"";?>><a href="?modul=arsip&content=awal&file=prosestahun"><i class="fa fa-circle-o"></i> No Awal Tahun Surat Masuk</a></li>
                  <li<?PHP echo($_GET['content']=="awal2")?" class=\"active\"":"";?>><a href="?modul=arsip&content=awal2&file=prosestahun2"><i class="fa fa-circle-o"></i> No Awal Tahun Surat Keluar</a></li>
                  <li<?PHP echo($_GET['content']=="jabatan")?" class=\"active\"":"";?>><a href="?modul=arsip&content=jabatan&file=prosesbidang"><i class="fa fa-circle-o"></i> Daftar Nama Jabatan</a></li>
                  <li<?PHP echo($_GET['content']=="disposisi")?" class=\"active\"":"";?>><a href="?modul=arsip&content=disposisi&file=prosesbidang2"><i class="fa fa-circle-o"></i> Membuat Isi Disposisi</a></li>
			  </ul>	
            </li>

            <li>  
              <a href="?modul=arsip&file=bentuksurat">
                <i class="glyphicon glyphicon-book"></i> <span>Contoh Surat</span>
              </a>
            </li>  

          </ul>
        </section>
        <!-- /.sidebar -->
      </aside><!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Main content -->
        <section class="content">
			<?php
            //print_r($_GET);
            $select_modul="SELECT *FROM eps_modul WHERE url_seo='".$_GET['modul']."'";
            $query_modul=mysqli_query($GLOBALS["___mysqli_ston"], $select_modul);
            $array_modul=mysqli_fetch_array($query_modul);
            if(!empty($_GET['file']) and !empty($_GET['modul'])){
                if(file_exists("modul/$array_modul[folder]/$_GET[file].php")) {
                    include("modul/$array_modul[folder]/$_GET[file].php");
                }else{
                    echo "<h2>Error !<br/>Halaman tidak ditemukan !</h2>";
                }
            }
            ?>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b></b>
        </div>
        <strong>e-Pengurusan Surat &copy; Created by Bapenda Kabupaten Brebes</strong>
      </footer>
    <div class='control-sidebar-bg'></div>  
</div>
<div class="modal fade" id="keluar" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                Anda Yakin Mau Keluar Dari Program Ini ?
            </div>
            <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                  <a href="logout.php"><button type="button" class="btn btn-success">Yes</button></a>
            </div>
        </div>
    </div>
</div>                              
                    
	<script type="text/javascript" src="js/jquery.js"></script>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- Select2 -->
    <script src="plugins/select2/select2.full.min.js"></script>
    <!-- FastClick -->
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.min.js" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js" type="text/javascript"></script>
    <!-- iCheck 
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script> -->

    <!-- SlimScroll -->
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- DataTables -->
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/jquery.dataTables.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/dataTables.responsive.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/dataTables.bootstrap.js"></script>
    <script type="text/javascript" language="javascript" src="plugins/datatables/common.js"></script>
    
	<script>
      $(function () {
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": true,
 		  "responsive": true,
          "ordering": true,
          "info": true,
          "autoWidth": false
        });
      });

    </script>
    <script src="plugins/input-mask/jquery.inputmask.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.date.extensions.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.extensions.js" type="text/javascript"></script>
    <!-- date-range-picker -->
    <script src="js/moment.min.js" type="text/javascript"></script>
    <!-- bootstrap datepicker -->
    <script src="plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
    <script src="plugins/datepicker/locales/bootstrap-datepicker.id.js" type="text/javascript"></script>
    <!-- bootstrap rangepicker -->
	<script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- bootstrap color picker -->
    <script src="plugins/colorpicker/bootstrap-colorpicker.min.js" type="text/javascript"></script>
    <!-- bootstrap time picker -->
    <script src="plugins/timepicker/bootstrap-timepicker.min.js" type="text/javascript"></script>
    <!-- iCheck 1.0.1 -->
    <script src="plugins/iCheck/icheck.min.js"></script>
	<script src="plugins/pace-progress/pace.min.js"></script>
    <!-- Page script -->
    <script type="text/javascript">
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
      $(function () {
		$(".select2").select2();  
        //Datemask dd/mm/yyyy
        $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd-mm-yyyy"});
        //Datemask2 mm/dd/yyyy
        $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
        //Money Euro
        $("[data-mask]").inputmask();

        //Date range picker
        $('#tglusul').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglijazah').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglsk').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        //Date range picker with time picker
        $('#tgl1').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_skkgb').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_skjabatan').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl_lulus').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tmt_jabatan').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tgl').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tmt').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglusul').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglijazah').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        $('#tglsk').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#reservation2').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#reservation3').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
		$('#reservation4').datepicker({autoclose: 'true', format: 'dd-mm-yyyy', language: 'id'});
        //Date range picker with time picker
        $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
		
        //Date range as a button
        $('#daterange-btn').daterangepicker(
                {
                  ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract('days', 1), moment().subtract('days', 1)],
                    'Last 7 Days': [moment().subtract('days', 6), moment()],
                    'Last 30 Days': [moment().subtract('days', 29), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1).endOf('month')]
                  },
                  startDate: moment().subtract('days', 29),
                  endDate: moment()
                },
        function (start, end) {
          $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        );

        //iCheck for checkbox and radio inputs
        /*$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });*/

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });
      });
        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });	  
    </script>
</body>
</html>
<?PHP
}
?>
