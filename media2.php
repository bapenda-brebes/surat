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
			  $data_pengguna=$array_users[nama];
		  }else{
			  $select_users="SELECT *FROM users WHERE username='".$_SESSION['userkgb']."' AND password='".$_SESSION['passkgb']."'";
			  $query_users=mysqli_query($GLOBALS["___mysqli_ston"], $select_users);
			  $array_users=mysqli_fetch_array($query_users);
			  //$jumlah_users=mysql_num_rows($query_users); 
			  //$array_desa=mysql_fetch_array(mysql_query("SELECT * FROM eps_tablok WHERE KD='$array_users[kdlokasi]'"));
			  if($array_users['kdlokasi']){
				  $data_pengguna=$array_users['nama'];
		  }
		  }
		  ?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>eSIMBKD</title>
    
	<link rel="shortcut icon" href="podcast.png" />

    <!-- Bootstrap core CSS -->

    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />

    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- iCheck for checkboxes and radio inputs -->
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
    <!-- Bootstrap Color Picker -->
    <link href="plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet"/>
    <!-- Bootstrap time Picker -->
    <link href="plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet"/>
    <!-- Theme style -->
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" />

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
		$("#kec2").change(function(){
		var pangkat2 = $("#pangkat2").val();
		var kec2 = $("#kec2").val();
		$.ajax({
		url: "modul/mod_berkala/ambildesa2.php",
		data: "pangkat2="+pangkat2+"&kec2="+kec2,
		cache: false,
		success: function(msg){
		//jika data sukses diambil dari server kita tampilkan
		//di <select id=kota>
		$("#desa2").html(msg);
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
</script>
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

</head>
<body class="skin-blue sidebar-mini">
    <div class="wrapper">      
      <header class="main-header">
            <!-- Logo -->
            <a href="#" class="logo">
              <!-- mini logo for sidebar mini 50x50 pixels -->
              <span class="logo-mini"><b>BKD</b></span>
              <!-- logo for regular state and mobile devices -->
              <span class="logo-lg"><b>e-Sim</b> BKD</span>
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
              <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                  <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                      <span class="hidden-xs"><?=$data_pengguna?></span>
                    </a>
                  </li>
                  <!-- Control Sidebar Toggle Button -->
                  <li>
                    <a href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                  </li>
                </ul>
             </div>
        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image"></div>
            <div class="pull-left info"></div>
          </div>
          <!-- search form -->
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="treeview">
              <a href="#">
                <i class="fa fa-laptop"></i>
                <span>Proses Berkala</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
				  <?PHP if(!$_SESSION['kode_user']){ ?>
                  <li><a href="?modul=berkala&file=usulkgb"><i class="fa fa-circle-o"></i> Usul Baru</a></li>
                  <?PHP } 
                  $akses1=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user = '".$_SESSION['kode_user']."' AND akses1='Y'"));
                  if($akses1>=1){ ?>
                      <li><a href="?modul=berkala&file=daftar-berkala-pengantar-gol-iii-dan-iv"><i class="fa fa-circle-o"></i> Pengantar Gol 3 dan 4</a></li>
                      <?PHP
                  }
                  $akses2=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user = '".$_SESSION['kode_user']."' AND akses2='Y'"));
                  if($akses2>=1){ ?>
                      <li><a href="?modul=berkala&file=daftar-berkala-gol-i-dan-ii"><i class="fa fa-circle-o"></i> SK Berkala Gol 1 dan 2</a></li>
                      <?PHP
                  }
                  $akses3=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT *FROM akses_berkala WHERE kode_user = '".$_SESSION['kode_user']."' AND akses3='Y'"));
                  if($akses3>=1){ ?>
                      <li><a href="?modul=berkala&file=daftar-berkala-guru"><i class="fa fa-circle-o"></i> Buat SK Berkala Guru</a></li>
                      <?PHP
                  }
                  ?>
                  <li><a href="?modul=berkala&file=rekap"><i class="fa fa-circle-o"></i> Rekap Berkala</a></li>
              </ul>
            </li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-laptop"></i>
                <span>Proses Ijin Belajar</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
            </li>    
            <li class="treeview">
              <a href="#">
                <i class="fa fa-laptop"></i>
                <span>Proses SK Fungsional</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
            </li>    
            <li class="treeview">
              <a href="#">
                <i class="fa fa-laptop"></i>
                <span>Komentar Anda</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li><a href="?modul=share&file=info"><i class="fa fa-circle-o"></i> Berbagi Info</a></li>
                  <li><a href="?modul=pesan&file=contact"><i class="fa fa-circle-o"></i> Pesan</a></li>
                  <li><a href="?modul=berkala&file=alamat"><i class="fa fa-circle-o"></i> Edit Alamat</a></li>
			  </ul>	
            </li>    
            <li class="treeview">
              <a href="#">
                <i class="fa fa-book"></i>
                <span>Modul Menu</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li><a href="?modul=modul&file=modul"><i class="fa fa-circle-o"></i> Modul</a></li>
			  </ul>
            </li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-user"></i>
                <span>User</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li><a href="?modul=user&file=admin"><i class="fa fa-circle-o"></i> Admin</a></li>
                  <li><a href="?modul=user&file=users"><i class="fa fa-circle-o"></i> Users</a></li>
              </ul>
            </li>  
            <li><a href="logout.php"><i class="fa fa-power-off"></i> <span>Keluar</span></a></li>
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
        <strong>Copyright &copy; e-Sim BKD Brebes</strong>
      </footer>
    <div class='control-sidebar-bg'></div>  
	</div>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- FastClick -->
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.min.js" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>

    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <!-- SlimScroll -->
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- page script -->
    <script type="text/javascript">
      $(function () {
        $("#example1").dataTable();
        $('#example2').dataTable({
          "bPaginate": true,
          "bLengthChange": false,
          "bFilter": false,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false
        });
      });
    </script>

    <script src="plugins/input-mask/jquery.inputmask.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.date.extensions.js" type="text/javascript"></script>
    <script src="plugins/input-mask/jquery.inputmask.extensions.js" type="text/javascript"></script>
    <!-- date-range-picker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- bootstrap color picker -->
    <script src="plugins/colorpicker/bootstrap-colorpicker.min.js" type="text/javascript"></script>
    <!-- bootstrap time picker -->
    <script src="plugins/timepicker/bootstrap-timepicker.min.js" type="text/javascript"></script>
    <!-- Page script -->
    <script type="text/javascript">
      $(function () {
        //Datemask dd/mm/yyyy
        $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
        //Datemask2 mm/dd/yyyy
        $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
        //Money Euro
        $("[data-mask]").inputmask();

        //Date range picker
        $('#reservation').daterangepicker();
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
      });
    </script>
</body>
</html>
<?PHP
}
?>
