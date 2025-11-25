<?php  
 
/**
 * @author Achmad Solichin
 * @website http://achmatim.net
 * @email achmatim@gmail.com
 */
$kdusul=$_POST['kdusul'];
$tglsk=$_POST['tglsk'];
$tgl=substr($tglsk,0,2);
$bln=substr($tglsk,3,2);
$thn=substr($tglsk,6,4);
$tglsk2 = $thn."-".$bln."-".$tgl;

require_once 'koneksi.php';
require('fpdf/fpdf.php');
require('fungsi.php');

$data=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM eps_ijinbelajar ORDER BY nourut ASC")) or die(mysqli_error($GLOBALS["___mysqli_ston"]));
 
class FPDF_AutoWrapTable extends FPDF {
  	private $data = array();
  	private $options = array(
  		'filename' => '',
  		'destinationfile' => '',
  		'paper_size'=>'Legal',
  		'orientation'=>'L'
  	);
 
  	function __construct($data = array(), $options = array()) {
    	parent::__construct();
    	$this->data = $data;
    	$this->options = $options;
	}
 
	public function rptDetailData () {
		//
		$border = 0;
		$this->AddPage();
		$this->SetAutoPageBreak(true,60);
		$this->AliasNbPages();
		$left = 25;
 
		//header
		$this->SetFont("", "", 9);
		$this->Cell(550, 12, '',0,0);
		$this->Cell(55, 12, 'LAMPIRAN',0);
		$this->Cell(6,12,':',0); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(4,12,'SURAT IZIN BELAJAR BUPATI BREBES',0,1); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(550, 12, '',0,0);
		$this->Cell(55, 12, '',0);
		$this->Cell(6,12,'',0); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(65,12,'NOMOR',0); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(4,12,':  892 /',0,1); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(550, 12, '',0,0,'L');
		$this->Cell(55, 12, '',0);
		$this->Cell(6,12,'',0); //TBLR (untuk garis)=> B = Bottom,
		//$this->Cell(15,6,'',0,0,'L'); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(65,12,'TANGGAL',0); //TBLR (untuk garis)=> B = Bottom,
		$this->Cell(4,12,':',0); //TBLR (untuk garis)=> B = Bottom,

		//$this->Cell(0, 1, " ", "B");
		$this->Ln(10);
		$this->SetFont("", "", 9);
		$this->Cell(599, 12, '',0,1);
		$this->SetX($left); $this->Cell(0, 10, 'DAFTAR NOMINATIF PEGAWAI NEGERI SIPIL DI LINGKUNGAN PEMERINTAH KABUPATEN BREBES', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, 'YANG DAPAT DIBERIKAN SURAT IZIN BELAJAR', 0, 1,'C');
		$this->Ln(10);
 
		$h = 15;
		$left = 40;
		$top = 80;
		//$this->SetAutoPageBreak(true,60);
		#tableheader
		$this->SetFillColor(255);//TBLR
		$left = $this->GetX();		
		$this->Cell(25,20,'No','TL',0,'C',true);
		$this->SetX($left += 25); $this->Cell(70, 20, 'Kepala Unit','TL', 0,'C',true);
		$this->SetX($left += 70); $this->Cell(70, 20, 'No Surat','TL', 0,'C',true);
		$this->SetX($left += 70); $this->Cell(60, 20, 'Tanggal Surat', 'TL', 0,'C',true);
		$this->SetX($left += 60); $this->Cell(90, 20, 'Nama','TL', 0, 'C',true);
		$this->SetX($left += 90); $this->Cell(50, 20, 'NIP', 'TL', 0, 'C',true);
		$this->SetX($left += 50); $this->Cell(60, 20, 'Pangkat', 'TL', 0, 'C',true);
		$this->SetX($left += 60); $this->Cell(60, 20, 'Pendidikan', 'TL', 0, 'C',true);
		$this->SetX($left += 60); $this->Cell(70, 20, 'Jabatan','TL', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, 20, 'Unit', 'TL', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, 20, 'Jenjang Pend.', 'TL', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, 20, 'Program studi', 'TL', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, 20, 'Perguruan', 'TL', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(50, 20, 'Tahun','TL', 0, 'C',true);
		$this->SetX($left += 50); $this->Cell(70, $h, '', 'L', 1, 'C',true);
		//$this->Ln(20);
		$left = $this->GetX();		
		$this->Cell(25,$h,'','L',0,'C',true);
		$this->SetX($left += 25); $this->Cell(70, $h, 'Organisasi','L', 0,'C',true);
		$this->SetX($left += 70); $this->Cell(70, $h, '','L', 0,'C',true);
		$this->SetX($left += 70); $this->Cell(60, $h, '','L', 0,'C',true);
		$this->SetX($left += 60); $this->Cell(90, $h, '', 'L', 0, 'C',true);
		$this->SetX($left += 90); $this->Cell(50, $h, '', 'L', 0, 'C',true);
		$this->SetX($left += 50); $this->Cell(60, $h, 'Gol', 'L', 0, 'C',true);
		$this->SetX($left += 60); $this->Cell(60, $h, 'Terakhir', 'L', 0, 'C',true);
		$this->SetX($left += 60); $this->Cell(70, $h, '', 'L', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, $h, 'Organisasi', 'L', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, $h, 'yg ditempuh', 'L', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, $h, 'yg diikuti', 'L', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(70, $h, 'Tinggi', 'L', 0, 'C',true);
		$this->SetX($left += 70); $this->Cell(50, $h, 'Akademik', 'L', 0, 'C',true);
		$this->SetX($left += 50); $this->Cell(70, $h, '', 'L', 1, 'C',true);

		$this->SetWidths(array(25,70,70,60,90,50,60,60,70,70,70,70,70,50));
		$this->SetAligns(array('C','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));
		$no = 1; $this->SetFillColor(255);
		foreach ($this->data as $baris) {
			$this->Row(
				array($no++,
				str_replace("Rsud","RSUD",ucwords(strtolower($baris['dari']))).' Kabupaten Brebes',
				$baris['nosurat'],
				tgl_indonesia($baris['tglsurat']),
				cek_nama($baris['b_02']),
				substr($baris['b_02'],0,8).' '.substr($baris['b_02'],8,6).' '.substr($baris['b_02'],14,1).' '.substr($baris['b_02'],15,3),
				cek_golongan($baris['e_04']),
				$baris['pendidikan'],
				cek_sd($baris['unor']),
				str_replace("Dan","dan",ucwords(strtolower(cek_unor($baris['instansi'])))),	
				cek_pendidikan($baris['kod']),			
				//cek_jenjang($baris['kd_fakultas']),
				str_replace("Dan","dan",ucwords(strtolower(cek_fakultas($baris['kd_fakultas'])))),			
				cek_pt($baris['kd_sekolah']),
				$baris['tahunakademik']
			));
		}
		$left = 500;
		$this->Ln(10);
		$this->SetFont("", "", 10);
		$this->Cell(100, 12, '',0,1);
		$this->SetX($left); $this->Cell(0, 10, 'BUPATI BREBES', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, '', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, '', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, '', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, '', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, '', 0, 1,'C');
		$this->SetX($left); $this->Cell(0, 10, 'Hj. IDZA PRIYANTI, SE', 0, 1,'C');
		$this->Ln(10);
 
	}
 
	public function printPDF () {
 
		if ($this->options['paper_size'] == "Legal") {
			$a = 8.3 * 72; //1 inch = 72 pt
			$b = 13.0 * 72;
			$this->FPDF($this->options['orientation'], "pt", array($a,$b));
		} else {
			$this->FPDF($this->options['orientation'], "pt", $this->options['paper_size']);
		}
 
	    $this->SetAutoPageBreak(false);
	    $this->AliasNbPages();
	    $this->SetFont("helvetica", "B", 10);
	    //$this->AddPage();
 
	    $this->rptDetailData();
 
	    $this->Output($this->options['filename'],$this->options['destinationfile']);
  	}
 
  	private $widths;
	private $aligns;
 
	function SetWidths($w)
	{
		//Set the array of column widths
		$this->widths=$w;
	}
 
	function SetAligns($a)
	{
		//Set the array of column alignments
		$this->aligns=$a;
	}
 
	function Row($data)
	{
		//Calculate the height of the row
		$nb=0;
		for($i=0;$i<count($data);$i++)
			$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
		$h=15*$nb;
		//Issue a page break first if needed
		$this->CheckPageBreak($h);
		//Draw the cells of the row
		for($i=0;$i<count($data);$i++)
		{
			$w=$this->widths[$i];
			$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
			//Save the current position
			$x=$this->GetX();
			$y=$this->GetY();
			//Draw the border
			$this->Rect($x,$y,$w,$h);
			//Print the text
			$this->MultiCell($w,15,$data[$i],0,$a);
			//Put the position to the right of the cell
			$this->SetXY($x+$w,$y);
		}
		//Go to the next line
		$this->Ln($h);
	}
 
	function CheckPageBreak($h)
	{
		//If the height h would cause an overflow, add a new page immediately
		if($this->GetY()+$h>$this->PageBreakTrigger)
			$this->AddPage($this->CurOrientation);
	}
 
	function NbLines($w,$txt)
	{
		//Computes the number of lines a MultiCell of width w will take
		$cw=&$this->CurrentFont['cw'];
		if($w==0)
			$w=$this->w-$this->rMargin-$this->x;
		$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
		$s=str_replace("\r",'',$txt);
		$nb=strlen($s);
		if($nb>0 and $s[$nb-1]=="\n")
			$nb--;
		$sep=-1;
		$i=0;
		$j=0;
		$l=0;
		$nl=1;
		while($i<$nb)
		{
			$c=$s[$i];
			if($c=="\n")
			{
				$i++;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
				continue;
			}
			if($c==' ')
				$sep=$i;
			$l+=$cw[$c];
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
				}
				else
					$i=$sep+1;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
			}
			else
				$i++;
		}
		return $nl;
	}
} //end of class
 
//contoh penggunaan
#koneksi ke database (disederhanakan)
//mysql_connect ("localhost", "root", "");
//mysql_select_db ("demo");
 
#ambil data dari DB dan masukkan ke array
$data = array();
$query = "SELECT * FROM eps_ijinbelajar where kdusul2='$kdusul' order by nourut";
$sql = mysqli_query($GLOBALS["___mysqli_ston"], $query);
while ($row = mysqli_fetch_assoc($sql)) {
	array_push($data, $row);
}
 
//pilihan
$options = array(
	'filename' => '', //nama file penyimpanan, kosongkan jika output ke browser
	'destinationfile' => '', //I=inline browser (default), F=local file, D=download
	'paper_size'=>'Legal',	//paper size: F4, A3, A4, A5, Letter, Legal
	'orientation'=>'L' //orientation: P=portrait, L=landscape
);
 
$tabel = new FPDF_AutoWrapTable($data, $options);
$tabel->printPDF();

?>