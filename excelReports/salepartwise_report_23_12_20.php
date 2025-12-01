<?php
require_once("../includes/config.php");
$access_brand = getAccessBrand($_SESSION['userid'],$link1);
//// extract all encoded variables
$frmstate = base64_decode($_REQUEST['frm_state']);
$frmloc = base64_decode($_REQUEST['frm_loc']);
$productid = base64_decode($_REQUEST['prod_code']);
$brandid = base64_decode($_REQUEST['brand']);
$modelid = base64_decode($_REQUEST['model']);
$doctypid =$_REQUEST['doc_typ'];

////// filters value/////
//////// get date /////////////////////////
if ($_REQUEST['daterange'] != ""){
	$date_range = explode(" - ",$_REQUEST['daterange']);
	$daterange = "(sale_date  >= '".$date_range[0]."' and sale_date  <= '".$date_range[1]."')";
}
else{
	$daterange = "1";
}
/*
## selected  from_state
if($frmstate != ""){
	$from_state = "and from_stateid in ( '".$frmstate."' )";
}else{
	$from_state = "";
}*/
## selected  frm_loc
if($frmloc != ""){
	$from_location = "and from_location in ( '".$frmloc."' )";
}else{
	$from_location = "and from_stateid in ( '".$frmstate."' )";
}
## selected  product
if($productid != ""){
	$product_id = "and product_id in ( '".$productid."' )";
}else{
	$product_id = "";
}
## selected  brand
if($brandid != ""){
	$brand_id = "and brand_id  in ('".$brandid."' )";
}else {
	$brand_id="and brand_id  in ($access_brand)";
}
## selected  model
if($modelid != ""){
	$model_id = "and model_id in( '".$modelid."' )";
}else{
	$model_id = "";
}
## selected  doc_typ
if($doctypid != ""){
	$doc_type_id = "and po_type='".$doctypid."'";
}else{
	$doc_type_id = "";
}
//////End filters value/////

/** Include PHPExcel */
require_once("../ExcelExportAPI/Classes/PHPExcel.php");
//require_once dirname(__FILE__) . '/../Classes/PHPExcel.php';


// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

// Set document properties
$objPHPExcel->getProperties()->setCreator("Candour Software")
							 ->setLastModifiedBy("Candour Software")
							 ->setTitle("Office 2007 XLSX Test Document")
							 ->setSubject("Office 2007 XLSX Test Document")
							 ->setDescription("Test document for Office 2007 XLSX.")
							 ->setKeywords("office 2007 openxml php")
							 ->setCategory("Partwise Sale");


// Add some data
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'S.No.')
            ->setCellValue('B1', 'Invoice Type')
            ->setCellValue('C1', 'Courier')
         	 ->setCellValue('D1', 'Docket no')
			->setCellValue('E1', 'From Location Name')
			->setCellValue('F1', 'Job No')
			->setCellValue('G1', 'Model')
			->setCellValue('H1', 'Part Description')
			->setCellValue('I1', 'To Location Name')
			->setCellValue('J1', 'PO No.')
			->setCellValue('K1', 'Invoice number')
			->setCellValue('L1', 'Invoice date')
			->setCellValue('M1', 'GSTIN / UIN of recipient')
			->setCellValue('N1', 'State of To Location Invoice')
			->setCellValue('O1', 'State of From Location Invoice')
			->setCellValue('P1', 'Total Invoice Value')
			->setCellValue('Q1', 'Original Invoice Number')
			->setCellValue('R1', 'Rate')
			->setCellValue('S1', 'IGST Rate')
			->setCellValue('T1', 'IGST Tax Amount')
			->setCellValue('U1', 'SGST Rate')
			->setCellValue('V1', 'SGST Tax Amount')	
			->setCellValue('W1', 'CGST Rate')
			->setCellValue('X1', 'CGST Tax Amount')
			->setCellValue('Y1', 'HSN')
			->setCellValue('Z1', 'Description of goods sold')	
			->setCellValue('AA1', 'UQC of goods sold')	
			->setCellValue('AB1', 'Quantity of goods sold')	
			->setCellValue('AC1', 'Status')
			->setCellValue('AD1', 'Type')
			->setCellValue('AE1', 'Asc Receive Date')
			->setCellValue('AF1', 'Brand Name')
			->setCellValue('AG1', 'Product Name')
			->setCellValue('AH1', 'City of To Location Invoice')
			->setCellValue('AI1', 'City of Form Location Invoice')
			->setCellValue('AJ1', 'Partcode');
////////////////
///////////////////////
cellColor('B1', 'F28A8C');
cellColor('A1', 'F28A8C');
cellColor('C1', 'F28A8C');
cellColor('D1', 'F28A8C');
cellColor('E1', 'F28A8C');
cellColor('F1', 'F28A8C');
cellColor('G1', 'F28A8C');
cellColor('H1', 'F28A8C');
cellColor('I1', 'F28A8C');
cellColor('J1', 'F28A8C');
cellColor('K1', 'F28A8C');
cellColor('L1', 'F28A8C');
cellColor('M1', 'F28A8C');
cellColor('N1', 'F28A8C');
cellColor('O1', 'F28A8C');
cellColor('P1', 'F28A8C');
cellColor('Q1', 'F28A8C');
cellColor('R1', 'F28A8C');cellColor('S1', 'F28A8C');cellColor('T1', 'F28A8C');cellColor('U1', 'F28A8C');cellColor('V1', 'F28A8C');cellColor('W1', 'F28A8C');cellColor('X1', 'F28A8C');cellColor('Y1', 'F28A8C');cellColor('Z1', 'F28A8C');cellColor('AA1', 'F28A8C');cellColor('AB1', 'F28A8C');cellColor('AC1', 'F28A8C');cellColor('AD1', 'F28A8C');cellColor('AE1', 'F28A8C');cellColor('AF1', 'F28A8C');cellColor('AG1', 'F28A8C');cellColor('AH1', 'F28A8C');cellColor('AI1', 'F28A8C');cellColor('AJ1', 'F28A8C');
///////////////////////////////////////////////
// Miscellaneous glyphs, UTF-8
$i=2;
$count=1;

$sql_loc=mysqli_query($link1,"Select * from billing_master where $daterange $from_location $doc_type_id");
while($row_loc = mysqli_fetch_array($sql_loc)){
$sql = mysqli_query($link1,"Select * from billing_product_items where challan_no= '$row_loc[challan_no]' $product_id $brand_id $model_id ");
while($row = mysqli_fetch_array($sql)){

$partdis="";
if($row['partcode']!="SERVICE"){
	$partdis=getAnyDetails($row['partcode'],"part_desc","partcode","partcode_master",$link1); 
}else{
	$partdis="SERVICE";
}

$tolocation="";
if($row['to_location']!=""){
	$toloc=getAnyDetails($row['to_location'],"locationname","location_code","location_master",$link1);
	if($toloc){
		$tolocation=$toloc;
	}else{
		$tolocation=$row['to_location'];
	}
}else{
	$tolocation=$row['to_location'];
}	

$ctyf=getAnyDetails($row_loc['from_location'],"cityid","location_code","location_master",$link1);
$ctyt=getAnyDetails($row_loc['to_location'],"cityid","location_code","location_master",$link1);

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$i, $count)
			->setCellValue('B'.$i, $row_loc['document_type'])
			 ->setCellValue('C'.$i, $row_loc['courier'])
			->setCellValue('D'.$i, $row_loc['docket_no'])
			->setCellValue('E'.$i,  getAnyDetails($row['from_location'],"locationname","location_code","location_master",$link1))
			->setCellValue('F'.$i, $row['job_no'])
			->setCellValue('G'.$i, getAnyDetails($row['model_id'],"model","model_id","model_master",$link1))
          	->setCellValue('H'.$i, $partdis)
			->setCellValue('I'.$i, $tolocation)
			->setCellValue('J'.$i, $row_loc['po_no'])
			->setCellValue('K'.$i, $row_loc['challan_no'])
			->setCellValue('L'.$i, dt_format2($row_loc['sale_date']))
			->setCellValue('M'.$i, $row_loc['from_gst_no'])
			->setCellValue('N'.$i, getAnyDetails($row_loc['to_stateid'],"state","stateid","state_master",$link1))
			->setCellValue('O'.$i, getAnyDetails($row_loc['from_stateid'],"state","stateid","state_master",$link1))
			->setCellValue('P'.$i, $row_loc['total_cost'])
			->setCellValue('Q'.$i, $row_loc['po_no'])
			->setCellValue('R'.$i, $row['price'])
			->setCellValue('S'.$i, $row['igst_per'])
			->setCellValue('T'.$i, $row['igst_amt'])
			->setCellValue('U'.$i, $row['sgst_per'])
			->setCellValue('V'.$i, $row['sgst_amt'])
			->setCellValue('W'.$i, $row['cgst_per'])
			->setCellValue('X'.$i, $row['cgst_amt'])
			->setCellValue('Y'.$i, $row['hsn_code'])
			->setCellValue('Z'.$i, $row['part_name'])
			->setCellValue('AA'.$i, $row['uom'])
			->setCellValue('AB'.$i, $row['qty'])
			->setCellValue('AC'.$i, getDispatchStatus($row_loc['status']))
			->setCellValue('AD'.$i, $row_loc['po_type'])
			->setCellValue('AE'.$i, dt_format($row_loc['receive_date']))
			->setCellValue('AF'.$i, getAnyDetails($row['brand_id'],"brand","brand_id","brand_master",$link1))
			->setCellValue('AG'.$i, getAnyDetails($row['product_id'],"product_name","product_id","product_master",$link1))
			->setCellValue('AH'.$i, getAnyDetails($ctyt,"city","cityid","city_master",$link1))
			->setCellValue('AI'.$i, getAnyDetails($ctyf,"city","cityid","city_master",$link1))
			->setCellValue('AJ'.$i, $row['partcode']);
			$i++;
			$count++;
			}
					
}
// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('Simple');


// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="sale_partwisereport.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
