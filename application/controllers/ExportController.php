<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ExportModel');
		// $this->load->library('Pdf');
	}
	
	public function index()
	{
		$data = array();
		$data['teamData'] = $this->ExportModel->getTeamDetails();
        $data['memberData'] = $this->ExportModel->getMemberDetails();
        $data['donationData'] = $this->ExportModel->getDonationDetails();
		$data['teamDataExcel'] = $this->ExportModel->getTeamDetailsExcel();
		$data['memberDataExcel'] = $this->ExportModel->getMemberDetailsExcel();
		$data['donationDataExcel'] = $this->ExportModel->getDonationDetailsExcel();
		$data['teamDataPdf'] = $this->ExportModel->getTeamDetailsPdf();
		$data['memberDataPdf'] = $this->ExportModel->getMemberDetailsPdf();
		$data['donationDataPdf'] = $this->ExportModel->getDonationDetailsPdf();
	}

	// Export data in CSV format
	public function teamExportCSV()
	{
		
		//csv file name
		$filename = 'Team Management' . date('Y-m-d').'.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv "); 

		// get data
		$teamData = $this->ExportModel->getTeamDetails();

		// file creation
		$file = fopen('php://output', 'w');

		$header = array("ID","Name","Role Type","Designation","Mobile No.","Email ID","Address","Facebook","Twitter","Linkedin","Instagram","Description","Add Date");
		fputcsv($file, $header);

		foreach ($teamData as $key=>$line){
		 fputcsv($file,$line);
		}

		fclose($file);
		exit;
	}

    public function memberExportCSV()
	{
		
       
		//csv file name
		$filename = 'Enquire Management' . date('Y-m-d').'.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv "); 

		// get data
		$memberData = $this->ExportModel->getMemberDetails();

		// file creation
		$file = fopen('php://output', 'w');

		$header = array("ID","Name","Class","Phone","School","Email","Message","Date");
		fputcsv($file, $header);

		foreach ($memberData as $key=>$line){
		 fputcsv($file,$line);
		}

		fclose($file);
		exit;
	}

 

	

	public function memberExportExcel() {
		$fileName = 'Enquire Management.xlsx';  
		$memberDataExcel = $this->ExportModel->getMemberDetailsExcel();
		$spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
       	$sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Class');
        $sheet->setCellValue('D1', 'Email ID');
		$sheet->setCellValue('E1', 'Phone');
        $sheet->setCellValue('F1', 'School');
		$sheet->setCellValue('G1', 'Message');
        $sheet->setCellValue('H1', 'Date');
	   $rows = 2;
        foreach ($memberDataExcel as $val){
            $sheet->setCellValue('A' . $rows, $val['id']);
            $sheet->setCellValue('B' . $rows, $val['name']);
            $sheet->setCellValue('C' . $rows, $val['class']);
            $sheet->setCellValue('D' . $rows, $val['email']);
	    	$sheet->setCellValue('E' . $rows, $val['phone']);
            $sheet->setCellValue('F' . $rows, $val['school']);
			$sheet->setCellValue('G' . $rows, $val['message']);
            $sheet->setCellValue('H' . $rows, $val['add_date']);
		   $rows++;
        } 
        $writer = new Xlsx($spreadsheet);
		$writer->save("upload/member_export/".$fileName);
		header("Content-Type: application/vnd.ms-excel");
        redirect(base_url()."/upload/member_export/".$fileName);              
    }

	
  public function createTeamPdf($fileName,$html) {
		ob_start(); 
		// Include the main TCPDF library (search for installation path).
		$this->load->library('Pdf');
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('ISKCON');
		$pdf->SetTitle('ISKCON');
		$pdf->SetSubject('ISKCON');
		$pdf->SetKeywords('ISKCON');

		// set default header data
		$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

		// set header and footer fonts
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		// $pdf->SetMargins(PDF_MARGIN_LEFT, 0, PDF_MARGIN_RIGHT);
		// $pdf->SetHeaderMargin(0);
		// $pdf->SetFooterMargin(0);

		// set margins
$pdf->SetMargins(5, 10, 5);
$pdf->SetHeaderMargin(1);
$pdf->SetFooterMargin(1);

// set auto page breaks
// $pdf->SetAutoPageBreak(TRUE, 1);

		// set auto page breaks
		//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$pdf->SetAutoPageBreak(TRUE, 1);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		}       

		// set font
		$pdf->SetFont('dejavusans', '', 10);

		// add a page
		$pdf->SetDisplayMode('fullpage', 'SinglePage', 'UseNone');

		// set font
		
		// $pdf->AddPage('P', 'A4');
		// $pdf->Cell(0, 0, 'A4 PORTRAIT', 1, 1, 'C');
		
		$pdf->AddPage('L', 'A4');
		// $pdf->Cell(0, 0, 'iskcon', 1, 1, 'C');

		// output the HTML content
		$pdf->writeHTML($html, true, false, true, false, '');

		// reset pointer to the last page
		$pdf->lastPage();       
		ob_end_clean();
		//Close and output PDF document
		

		
		// $pdf->Output(base_url($fileName,"D"));        
		$pdf->Output($fileName,"D");        

	}

	public function generateMemberPdfFile() {
		$data = array();            
		$htmlContent='';
		$data['memberDataPdf'] = $this->ExportModel->getMemberDetailsPdf();
		// echo"<pre>";print_r($data['teamDataPdf']);die;  
		$htmlContent = $this->load->view('pdf/enquire', $data, TRUE);     
		$createPDFFile = 'Member-Management-'.date('Y-m-d').'.pdf';
		$this->createMemberPdf($createPDFFile, $htmlContent);
        redirect(base_url().$createPDFFile);
	 }

	 public function createMemberPdf($fileName,$html) {
		ob_start(); 
		// Include the main TCPDF library (search for installation path).
		$this->load->library('Pdf');
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('ISKCON');
		$pdf->SetTitle('ISKCON');
		$pdf->SetSubject('ISKCON');
		$pdf->SetKeywords('ISKCON');

		// set default header data
		$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

		// set header and footer fonts
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		// $pdf->SetMargins(PDF_MARGIN_LEFT, 0, PDF_MARGIN_RIGHT);
		// $pdf->SetHeaderMargin(0);
		// $pdf->SetFooterMargin(0);

		// set margins
$pdf->SetMargins(5, 10, 5);
$pdf->SetHeaderMargin(1);
$pdf->SetFooterMargin(1);

// set auto page breaks
// $pdf->SetAutoPageBreak(TRUE, 1);

		// set auto page breaks
		//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$pdf->SetAutoPageBreak(TRUE, 1);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		}       

		// set font
		$pdf->SetFont('dejavusans', '', 10);

		// add a page
		$pdf->SetDisplayMode('fullpage', 'SinglePage', 'UseNone');

		// set font
		
		// $pdf->AddPage('P', 'A4');
		// $pdf->Cell(0, 0, 'A4 PORTRAIT', 1, 1, 'C');
		
		$pdf->AddPage('L', 'A4');
		// $pdf->Cell(0, 0, 'iskcon', 1, 1, 'C');

		// output the HTML content
		$pdf->writeHTML($html, true, false, true, false, '');

		// reset pointer to the last page
		$pdf->lastPage();       
		ob_end_clean();
		//Close and output PDF document
		

		
		// $pdf->Output(base_url($fileName,"D"));        
		$pdf->Output($fileName,"D");        

	}

	public function generateDonationPdfFile() {
		$data = array();            
		$htmlContent='';
		$data['donationDataPdf'] = $this->ExportModel->getDonationDetailsPdf();
		// echo"<pre>";print_r($data['teamDataPdf']);die;  
		$htmlContent = $this->load->view('pdf/donation', $data, TRUE);     
		$createPDFFile = 'Donation-Management-'.date('Y-m-d').'.pdf';
		$this->createDonationPdf($createPDFFile, $htmlContent);
        redirect(base_url().$createPDFFile);
	 }

	 public function createDonationPdf($fileName,$html) {
		ob_start(); 
		// Include the main TCPDF library (search for installation path).
		$this->load->library('Pdf');
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('ISKCON');
		$pdf->SetTitle('ISKCON');
		$pdf->SetSubject('ISKCON');
		$pdf->SetKeywords('ISKCON');

		// set default header data
		$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

		// set header and footer fonts
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		// $pdf->SetMargins(PDF_MARGIN_LEFT, 0, PDF_MARGIN_RIGHT);
		// $pdf->SetHeaderMargin(0);
		// $pdf->SetFooterMargin(0);

		// set margins
$pdf->SetMargins(5, 10, 5);
$pdf->SetHeaderMargin(1);
$pdf->SetFooterMargin(1);

// set auto page breaks
// $pdf->SetAutoPageBreak(TRUE, 1);

		// set auto page breaks
		//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$pdf->SetAutoPageBreak(TRUE, 1);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		}       

		// set font
		$pdf->SetFont('dejavusans', '', 10);

		// add a page
		$pdf->SetDisplayMode('fullpage', 'SinglePage', 'UseNone');

		// set font
		
		// $pdf->AddPage('P', 'A4');
		// $pdf->Cell(0, 0, 'A4 PORTRAIT', 1, 1, 'C');
		
		$pdf->AddPage('L', 'A4');
		// $pdf->Cell(0, 0, 'iskcon', 1, 1, 'C');

		// output the HTML content
		$pdf->writeHTML($html, true, false, true, false, '');

		// reset pointer to the last page
		$pdf->lastPage();       
		ob_end_clean();
		//Close and output PDF document
		

		
		// $pdf->Output(base_url($fileName,"D"));        
		$pdf->Output($fileName,"D");        

	}
}