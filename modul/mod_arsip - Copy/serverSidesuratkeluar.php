<?php
//print_r($_SESSION);

	/**
		* Script:    DataTables server-side script for PHP 5.2+ and mysql 4.1+
		* Notes:     Based on a script by Allan Jardine that used the old PHP mysql_* functions.
		*            Rewritten to use the newer object oriented mysqli extension.
		* Copyright: 2010 - Allan Jardine (original script)
		*            2012 - Kari Söderholm, aka Haprog (updates)
		* License:   GPL v2 or BSD (3-point)
	*/
	mb_internal_encoding('UTF-8');
	
	/**
		* Array of database columns which should be read and sent back to DataTables. Use a space where
		* you want to insert a non-database field (for example a counter or static image)
	*/
	$aColumns = array('id', 'kodekla', 'indeks', 'no_agenda', 'nosurat', 'perihal','kodeskpd', 'kode_kasi', 'tglsurat', 'lampiran', 'catatan', 'kode', 'tahun', 'gambar_user'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'no_agenda';
	
	// DB table to use
	$sTable = 'tb_suratkeluar'; // Nama Tabel
	//Koneksi Database
	require_once'../../koneksi.php';
	require_once'../../fungsi.php';
		
	// Input method (use $_GET, $_POST or $_REQUEST)
	$input =& $_POST;

	$gaSql['charset']  = 'utf8';
	
	/**
		* mysql connection
	*/
	
	if (mysqli_connect_error()) {
		die( 'Error connecting to mysql server (' . mysqli_connect_errno() .') '. mysqli_connect_error() );
	}
	
	if (!$db->set_charset($gaSql['charset'])) {
		die( 'Error loading character set "'.$gaSql['charset'].'": '.$db->error );
	}
	
	
	/**
		* Paging
	*/
	$sLimit = "";
	if ( isset( $input['iDisplayStart'] ) && $input['iDisplayLength'] != '-1' ) {
		$sLimit = " LIMIT ".intval( $input['iDisplayStart'] ).", ".intval( $input['iDisplayLength'] );
	}
	
	
	/**
		* Ordering
	*/
	$aOrderingRules = array();
	if ( isset( $input['iSortCol_0'] ) ) {
		$iSortingCols = intval( $input['iSortingCols'] );
		for ( $i=0 ; $i<$iSortingCols ; $i++ ) {
			if ( $input[ 'bSortable_'.intval($input['iSortCol_'.$i]) ] == 'true' ) {
				$aOrderingRules[] =
                "`".$aColumns[ intval( $input['iSortCol_'.$i] ) ]."` "
                .($input['sSortDir_'.$i]==='desc' ? 'desc' : 'desc');
			}
		}
	}
	
	if (!empty($aOrderingRules)) {
		$sOrder = " ORDER BY ".implode(", ", $aOrderingRules);
		} else {
		$sOrder = "";
	}
	
	
	/**
		* Filtering
		* NOTE this does not match the built-in DataTables filtering which does it
		* word by word on any field. It's possible to do here, but concerned about efficiency
		* on very large tables, and mysql's regex functionality is very limited
	*/
	$iColumnCount = count($aColumns);
	
	if ( isset($input['sSearch']) && $input['sSearch'] != "" ) {
		$aFilteringRules = array();
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			if ( isset($input['bSearchable_'.$i]) && $input['bSearchable_'.$i] == 'true' ) {
				$aFilteringRules[] = "`".$aColumns[$i]."` LIKE '%".$db->real_escape_string( $input['sSearch'] )."%'";
			}
		}
		if (!empty($aFilteringRules)) {
			$aFilteringRules = array('('.implode(" OR ", $aFilteringRules).')');
		}
	}
	
	// Individual column filtering
	for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
		if ( isset($input['bSearchable_'.$i]) && $input['bSearchable_'.$i] == 'true' && $input['sSearch_'.$i] != '' ) {
			$aFilteringRules[] = "`".$aColumns[$i]."` LIKE '%".$db->real_escape_string($input['sSearch_'.$i])."%'";
		}
	}
	//Akses Berkala
	//$queryaksesberkala=$db->query("SELECT *FROM akses_berkala WHERE kode_user='".$_POST['table2']."'");
	//$arrayaksesberkala=$queryaksesberkala->fetch_assoc();

	//$queryaksesberkala=$db->query("SELECT *FROM tb_rpangkat WHERE nip='".$_POST['table']."'");
	//$arrayaksesberkala=$queryaksesberkala->fetch_assoc();

	//$queryaksesberkala=$db->query("SELECT *FROM tb_surat WHERE tahun='".$_POST['table']."'");
	//$arrayaksesberkala=$queryaksesberkala->fetch_assoc();

	if (!empty($aFilteringRules)) {
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND tahun='".$_POST['table']."'";
		} else {
		$sWhere = " WHERE tahun='".$_POST['table']."'";
	}
	
	
	/**
		* SQL queries
		* Get data to display
	*/
	$aQueryColumns = array();
	foreach ($aColumns as $col) {
		if ($col != ' ') {
			$aQueryColumns[] = $col;
		}
	}
	
	$sQuery = "
    SELECT SQL_CALC_FOUND_ROWS `".implode("`, `", $aQueryColumns)."`
    FROM `".$sTable."`".$sWhere.$sOrder.$sLimit;
	
	$rResult = $db->query( $sQuery ) or die($db->error);
	
	// Data set length after filtering
	$sQuery = "SELECT FOUND_ROWS()";
	$rResultFilterTotal = $db->query( $sQuery ) or die($db->error);
	list($iFilteredTotal) = $rResultFilterTotal->fetch_row();
	
	// Total data set length
	$sQuery = "SELECT COUNT(`".$sIndexColumn."`) FROM `".$sTable."`";
	$rResultTotal = $db->query( $sQuery ) or die($db->error);
	list($iTotal) = $rResultTotal->fetch_row();
	
	
	/**
		* Output
	*/
	$output = array(
    "sEcho"                => intval($input['sEcho']),
    "iTotalRecords"        => $iTotal,
    "iTotalDisplayRecords" => $iFilteredTotal,
    "aaData"               => array(),
	);
	
	$output = array(
    "sEcho"                => intval($input['sEcho']),
    "iTotalRecords"        => $iTotal,
    "iTotalDisplayRecords" => $iFilteredTotal,
    "aaData1"              => array(),
	);
//$strsql	  = "SELECT * from eps_berkala where kode_user='".$_POST['table2']."'";
//$data     = array();

//if($jml==0){
	// Looping Data
	$no=1;
	while ( $aRow = $rResult->fetch_assoc() ) {
		$row = array();

		$aa=$aRow['kode'];//2015-09-09
		$querygol=$db->query("SELECT *FROM tb_jenis WHERE kode='$aa'");
		$array_gol=$querygol->fetch_assoc();
		  
		$ab=$aRow['kodeskpd'];//2015-09-09
		$querygol2=$db->query("SELECT *FROM tb_skpd WHERE kodeskpd='$ab'");
		$array_gol2=$querygol2->fetch_assoc();

		$aaa=$aRow['kode_kasi'];//2015-09-09
		$querygolpengolah=$db->query("SELECT *FROM tb_kasi WHERE kode_kasi='$aaa'");
		$array_golpengolah=$querygolpengolah->fetch_assoc();

		$nomor=1;
		$ac=$aRow['no_agenda'];//2015-09-09
		$ad=$aRow['tahun'];//2015-09-09
		$btnpengikut= '';
		$cari=$db->query("SELECT *FROM tb_kasi_suratmasuk WHERE no_agenda='$ac' and tahun='$ad' and kasi='1' order by kode_kasi");
			while ( $hasil = $cari->fetch_assoc() ) {
				$cari2=$db->query("select * FROM tb_kasi where kode_kasi='".$hasil['kode_kasi']."'");
					$hasil2 = $cari2->fetch_assoc();
						$btnpengikut.= '<font style="font-size:12px">'.$nomor.'. '.$hasil2['kasi'].'<br/>';
		$nomor++; }

			$btn= '<font style="font-size:12px">'.'<a href="'.$aRow['gambar_user'].'" target="_blank" title="Download File">'.substr($aRow['gambar_user'],9,50).'</a>';

			$btnedit= '<a href="?modul=arsip&file=editsuratkeluar&id='.$aRow['id'].'"><button type="button" title="Edit" class="btn btn-success btn-xs"><i class="fa fa-pencil"></i></button></a> ';

           $btn2= '<center><form action="cetakdisposisi2.php" target="_blank">
		   <input type="hidden" name="id" value="'.$aRow['id'].'"></input>
		   <button type="submit" class="btn btn-primary btn-xs" title="Cetak Lembar Disposisi"><span class="glyphicon glyphicon-print"></span> </button><form><center> ';
		   
           $btn3= '<center><form action="cetakkartukendali.php" target="_blank">
		   <input type="hidden" name="id" value="'.$aRow['id'].'"></input>
		   <button type="submit" class="btn btn-primary btn-xs" title="Cetak Kartu Kendali"><span class="glyphicon glyphicon-print"></span> </button><form><center> ';

		   
		   
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		
		$row = array('<font style="font-size:12px">'.$array_gol2['skpd'], '<font style="font-size:12px">'.$aRow['no_agenda'], '<font style="font-size:12px">'.$array_gol['jenis'], '<font style="font-size:12px">'.'<center>'.$aRow['tahun'], '<font style="font-size:12px">'.$aRow['nosurat'], '<font style="font-size:12px">'.tgl_indonesia2($aRow['tglsurat']), '<font style="font-size:12px">'.$aRow['perihal'], '<font style="font-size:12px">'.$aRow['lampiran'], '<font style="font-size:12px">'.$array_golpengolah['kasi'], $btn, $btnedit);
		$output['aaData'][] = $row;
		$no++;
	}
	//}
	
	echo json_encode( $output );

?>
