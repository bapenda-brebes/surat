<?php
include "configurasi/koneksi.php";
include "configurasi/library.php";
include "configurasi/fungsi_indotgl.php";
include "configurasi/fungsi_combobox.php";
include "configurasi/class_paging.php";

// Bagian Home
if ($_GET[module]=='home'){
  echo "<h2>Loggin Succes</h2>
          <p>Hai <b>$_SESSION[namalengkap]</b>, selamat datang di Program Berkala Pemda Brebes
          <p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
          <p align=right>Login : $hari_ini, ";
  echo tgl_indo(date("Y m d")); 
  echo " Waktu "; 
  echo date("H:i:s");
  echo " WIB</p>";
}

// Bagian User
elseif ($_GET[module]=='profil'){
  include "modul/mod_profil/profil.php";
}

// Bagian User
elseif ($_GET[module]=='berkala'){
  include "modul/mod_berkala/berkala2.php";
  //include "modul/mod_berkala/proses/aa.php";
}

// Bagian Modul
elseif ($_GET[module]=='modul'){
  include "modul/mod_modul/modul.php";
}

// Bagian Barang
elseif ($_GET[module]=='barang'){
  include "modul/mod_barang/barang.php";
}

// Bagian Laporan
elseif ($_GET[module]=='laporan'){
  include "modul/mod_laporan/laporan.php";
}

elseif ($_GET[module]=='mod_berkala'){
  include "modul/mod_berkala/proses/aa.php";
}

// Apabila modul tidak ditemukan
else{
  echo "<p><b>MODUL BELUM ADA ATAU BELUM LENGKAP</b></p>";
}
?>
