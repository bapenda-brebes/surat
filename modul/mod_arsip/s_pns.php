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
	$aColumns = array( 'nourut', 'nip', 'hasilgambar', 'namafile', 'bentuk', 'size'); //Kolom Pada Tabel
	
	// Indexed column (used for fast and accurate table cardinality)
	$sIndexColumn = 'nourut';
	
	// DB table to use
	$sTable = 'tb_file'; // Nama Tabel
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
                .($input['sSortDir_'.$i]==='asc' ? 'asc' : 'asc');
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
	//Akses Berkala
	//$queryaksesberkala=$db->query("SELECT *FROM eps_tablok WHERE KD='".$_POST['table2']."'");
	//$arrayaksesberkala=$queryaksesberkala->fetch_assoc();

	if (!empty($aFilteringRules)) {
		$sWhere = " WHERE ".implode(" AND ", $aFilteringRules)." AND nip='".$_POST['table']."'";
		} else {
		$sWhere = " WHERE nip='".$_POST['table']."'";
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
	
//$strsql	  = "SELECT * from eps_berkala where kode_user='".$_POST['table2']."'";
//$data     = array();

//if($jml==0){
	// Looping Data
	$no=1;
	while ( $aRow = $rResult->fetch_assoc() ) {
		$row = array();
		$querynama=$db->query("SELECT *FROM eps_mastfip WHERE B_02='".$aRow['nip']."'");
		$array_nama=$querynama->fetch_assoc();

		//$ab=$aRow['tgllahir'];//2015-09-09
		//$tglsk1=substr($ab,8,2);//2015-09-01
		//$tglsk2=substr($ab,5,2);//2015-09-01
		//$tglsk3=substr($ab,0,4);//2015-09-01
		//$tglsk4=$tglsk1."-".$tglsk2."-".$tglsk3;//2015-09-01

		//$dataortu= '<a href="?modul=siswa&file=dataortu&nisn='.$aRow['nisn'].'"><button type="button" title="Edit" class="btn btn-warning btn-xs"><i class="fa fa-plus"></i> Data Ortu</button></a> ';

		//$btn= '<a href="#" onClick="editSiswa(\''.$aRow['nourut'].'\')"><button type="button" class="btn btn-flat btn-success btn-xs"><i class="fa fa-pencil"></i> </button></a> ';
		$size=round($aRow['size']/1000,2);
		//$btn2= '<font style="font-size:14px">'.'<a href="#" title="Nama File">'.$aRow['namafile'].'</a>';
		
		//$btn= '<a href="'.$aRow['hasilgambar'].'" target="_blank" title="Priview"><button type="button" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-list-alt"></i> Priview</button></a> ';
		$btn= '<a href="#" onClick="tampilDokumen(\''.$aRow['nourut'].'\', \''.$aRow['nip'].'\', \''.$aRow['namafile'].'\', \''.$aRow['bentuk'].'\')"><button type="button" class="btn btn-primary btn-xs">Priview</button></a> ';
		$btn.= '<a href="#" onClick="deleteDokumen(\''.$aRow['nourut'].'\', \''.$aRow['namafile'].'\', \''.$aRow['bentuk'].'\')"><button type="button" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i> </button></a> ';
	   /*$btncetak= '<center><form action="cetakbiodata.php" target="_blank">
	   <input type="hidden" name="nisn" value="'.$aRow['nisn'].'"></input>
	   <button type="submit" class="btn btn-primary btn-xs" title="Cetak Biodata Siswa"><span class="glyphicon glyphicon-print"></span> Biodata</button>
	   </form></center>';*/                                       
		
		for ( $i=0 ; $i<$iColumnCount ; $i++ ) {
			$row[] = $aRow[ $aColumns[$i] ];
		}
		//$aRow['nousul']
		$row = array('<center>'.$no, $aRow['namafile'], $array_nama['B_03'], '<div class="box-tools pull-right">'.$size.' KB', '<center>'.$btn);
		$output['aaData'][] = $row;
	$no++; }
	
	echo json_encode( $output );


?>
