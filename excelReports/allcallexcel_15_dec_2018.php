<?php
require_once("../includes/config.php");
/** Error reporting */
//error_reporting(E_ALL);
//ini_set('display_errors', TRUE);
//ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Asia/Calcutta');
$arrstatus = getJobStatus($link1);
$access_brand = getAccessBrand($_SESSION['userid'],$link1);

//// extract all encoded variables
$modelid = base64_decode($_REQUEST['modelid']);
$productid = base64_decode($_REQUEST['proid']);
$brandid = base64_decode($_REQUEST['brand']);
$state = base64_decode($_REQUEST['state']);
$status = base64_decode($_REQUEST['status']);
$substatus = base64_decode($_REQUEST['substatus']);
$loc_code = base64_decode($_REQUEST['location_code']);
$pending = base64_decode($_REQUEST['pending']);
////// filters value/////
//////// get date /////////////////////////
if ($_REQUEST['daterange'] != ""){
	$seldate = explode(" - ",$_REQUEST['daterange']);
	$fromdate = $seldate[0];
	$todate = $seldate[1];
}
else{
	$seldate = $today;
	$fromdate = $today;
	$todate = $today;
}
/////get location///////////////
if($loc_code!=""){
	$locationcode="location_code in ('".$loc_code."')";
}
else {
	$locationcode="1";
}
/////get model///////////////
if($modelid!=""){
	$model_id="and model_id in ('".$modelid."' )";
}
else {
	$model_id="";
}
/////get product///////////////
if($productid !=""){
	$product_id="and product_id in ('".$productid."' )";
}
else {
	$product_id="";
}
/////get brand///////////////
if($brandid !=""){
	$brand_id="and brand_id in ('".$brandid."')";
}
else {
	$brand_id="";
}
/////get status///////////////
if($status !=""){
	$st="and status in ('".$status."' )";
}
else {
	$st="";
}
/////get substatus///////////////
if($substatus !=""){
	$subst="and sub_status in ('".$substatus."' )";
}
else {
	$subst="";
}
/////get state///////////////
if($state !=""){
	$stateid="and state_id in('".$state."' )";
}
else {
	$stateid="";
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
							 ->setCategory("All Jobs");


// Add some data
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'S.No.')
            ->setCellValue('B1', 'State')
            ->setCellValue('C1', 'City')
         	 ->setCellValue('D1', 'ASC/L3 Name')
			->setCellValue('E1', 'ASC/L3 Code')
			->setCellValue('F1', 'Job Received From')
			->setCellValue('G1', 'Job For')
			->setCellValue('H1', 'Job Type')
			->setCellValue('I1', 'Warranty Status')
			->setCellValue('J1', 'Job No.')
			->setCellValue('K1', 'IMEI1')
			->setCellValue('L1', 'IMEI2')
			->setCellValue('M1', 'Model')
			->setCellValue('N1', 'Customer Name')
			->setCellValue('O1', 'Contact No.')
			->setCellValue('P1', 'Open Date(DD-MM-YYYY)')
			->setCellValue('Q1', 'Activation Date(DD-MM-YYYY)')
			->setCellValue('R1', 'POP Date(DD-MM-YYYY)')
			->setCellValue('S1', 'Defect Reported')
			->setCellValue('T1', 'Symptom Reported')
			 ->setCellValue('U1', 'PNA/PO No.')
			->setCellValue('V1', 'PNA 1')
			->setCellValue('W1', 'PNA 1 Description')
			->setCellValue('X1', ' Close Date')
			->setCellValue('Y1', 'Handover Date')
			->setCellValue('Z1', 'CWH Challan No.')
			->setCellValue('AA1', 'CWH Challan Date')
			->setCellValue('AB1', 'CWH Courier Name')
			->setCellValue('AC1', 'CWH Docket No.')
			->setCellValue('AD1', 'Escalate to L3 (SFR) Challan')
			->setCellValue('AE1', 'ASC To L3 Courier')
			->setCellValue('AF1', 'ASC To L3 Docket')
			->setCellValue('AG1', 'ASC To L3 Dispatch Date')
			->setCellValue('AH1', 'L3 SFR Receive Status')
			->setCellValue('AI1', 'L3 SFR Receive Date')
			->setCellValue('AJ1', 'L3 DIspatch Challan')
			->setCellValue('AK1', 'L3 Courier Name')
			->setCellValue('AL1', 'L3 Docket')
			->setCellValue('AM1', 'L3 Dispatch Date')
			->setCellValue('AN1', 'ASC Receive Status')
			->setCellValue('AO1', 'ASC Receive Date')
			->setCellValue('AP1', 'Pending at (ASC/L3)')
			->setCellValue('AQ1', 'Eng Name (L3)')
			->setCellValue('AR1', 'Job Status')
			->setCellValue('AS1', ' Remark')
			->setCellValue('AT1', ' DOA Remark')
			->setCellValue('AU1', 'Product')
			->setCellValue('AV1', 'Brand')
			->setCellValue('AW1', 'Aging')
			->setCellValue('AX1', 'TAT')
		    ->setCellValue('AY1', 'DOA Polybag No');
			
			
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
cellColor('R1', 'F28A8C');
cellColor('S1', 'F28A8C');
cellColor('T1', 'F28A8C');
cellColor('U1', 'F28A8C');
cellColor('V1', 'F28A8C');
cellColor('W1', 'F28A8C');
cellColor('X1', 'F28A8C');
cellColor('Y1', 'F28A8C');
cellColor('Z1', 'F28A8C');
cellColor('AA1', 'F28A8C');
cellColor('AB1', 'F28A8C');
cellColor('AC1', 'F28A8C');
cellColor('AD1', 'F28A8C');
cellColor('AE1', 'F28A8C');
cellColor('AF1', 'F28A8C');
cellColor('AG1', 'F28A8C');
cellColor('AH1', 'F28A8C');
cellColor('AI1', 'F28A8C');
cellColor('AJ1', 'F28A8C');
cellColor('AK1', 'F28A8C');
cellColor('AL1', 'F28A8C');
cellColor('AM1', 'F28A8C');
cellColor('AN1', 'F28A8C');cellColor('AO1', 'F28A8C');cellColor('AP1', 'F28A8C');cellColor('AQ1', 'F28A8C');cellColor('AR1', 'F28A8C');cellColor('AS1', 'F28A8C');
cellColor('AT1', 'F28A8C');cellColor('AU1', 'F28A8C');cellColor('AV1', 'F28A8C');cellColor('AW1', 'F28A8C');cellColor('AX1', 'F28A8C');cellColor('AY1', 'F28A8C');
////////////////////////////////
///////////////////////////////////////////////
// Miscellaneous glyphs, UTF-8
$i=2;
$count=1;
if($pending == 'checked'){
	$sql_loc = mysqli_query($link1,"Select * from jobsheet_data where ".$locationcode." ".$model_id." ".$stateid." ".$cityid." ".$product_id." ".$brand_id." and status not in('10' ,'12','6','11') and sub_status not in('92','411')");
}
else{
	$sql_loc = mysqli_query($link1,"Select * from jobsheet_data where ".$locationcode." and (open_date >= '".$fromdate."' and open_date <='".$todate."') ".$model_id." ".$st." ".$subst." ".$stateid." ".$product_id." ".$brand_id."");
}
while($row_loc = mysqli_fetch_array($sql_loc)){
	
	$partdesc="";
	 $statestr="";
	
	$resst=$arrstatus[$row_loc['sub_status']][$row_loc['status']];
	if($resst!=''){
		$res_st=$resst;
	}else{
		$row_set=mysqli_fetch_array(mysqli_query($link1,"select  display_status from jobstatus_master status_id='".$row_loc['sub_status']."' and main_status_id='".$row_loc['status']."'"));
		$res_st=$row_set['display_status'];
	}
	
$voc1 = getAnyDetails($row_loc['cust_problem'] ,"voc_desc","voc_code","voc_master" ,$link1);
$voc2 = getAnyDetails($row_loc['cust_problem2'] ,"voc_desc","voc_code","voc_master" ,$link1);
$voc3 = getAnyDetails($row_loc['cust_problem3'] ,"voc_desc","voc_code","voc_master" ,$link1);
if($row_loc['close_date'] =='0000-00-00' ){ $aging = daysDifference($today,$row_loc['open_date']);} else {$aging = "--" ;}
if($row_loc['close_date']  != '0000-00-00'){$tat = daysDifference($row_loc['close_date'],$row_loc['open_date']);}else{ $tat = "--" ;}

		///////////////////////////////////////////////////PNA Part Details//////////////////////////////
	$pono_det =mysqli_query($link1,"Select * from auto_part_request where job_no= '".$row_loc['job_no']."' ");
	while($pono = mysqli_fetch_array($pono_det)){
		if($partdesc==""){
			 $partdesc=getAnyDetails($pono['partcode'],"part_desc","partcode","partcode_master",$link1);
		}else{
			 $partdesc.=",".getAnyDetails($pono['partcode'],"part_desc","partcode","partcode_master",$link1);
		}
		if($statestr==""){
			 $statestr=$pono['partcode'];
		}else{
			 $statestr.=",".$pono['partcode'];
		}
		
	}
	$pono = mysqli_fetch_array(mysqli_query($link1,"Select po_no from po_items where job_no= '".$row_loc['job_no']."' "));
	$challan_no=mysqli_fetch_array(mysqli_query($link1,"Select challan_no from billing_product_items where job_no= '".$row_loc['job_no']."' "));
	$info=mysqli_fetch_array(mysqli_query($link1,"Select dc_date,courier ,docket_no from billing_master where challan_no = '".$challan_no['challan_no']."' ")); 	
	$asc_part=mysqli_fetch_array(mysqli_query($link1,"Select to_location,from_location,transaction_type,status from sfr_transaction where job_no = '".$row_loc['job_no']."' order by sno desc "));
	
	
	$asc_ch_details=mysqli_fetch_array(mysqli_query($link1,"Select challan_no from sfr_transaction where job_no = '".$row_loc['job_no']."'  order by sno desc "));
		
		$sfr_part=mysqli_fetch_array(mysqli_query($link1,"Select courier,docket_no,challan_date,receive_date,status from sfr_challan where challan_no = '".$asc_ch_details['challan_no']."' "));

	$l4_challan_details=mysqli_fetch_array(mysqli_query($link1,"Select challan_no from sfr_transaction where job_no = '".$row_loc['job_no']."'  order by sno desc "));
	
	$sfr_part_l4=mysqli_fetch_array(mysqli_query($link1,"Select courier,docket_no,challan_date,receive_date,status from sfr_challan where challan_no = '".$l4_challan_details['challan_no']."' "));
	
	if($row_loc['location_code'] == $asc_part['from_location']  &&  $asc_part['status']==1) {$sf_status = "Pending For Receive at L3";}else if($row_loc['location_code'] == $asc_part['from_location']  &&  $asc_part['status']==4) {$sf_status = "Received at L3";}else if($row_loc['location_code'] == $asc_part['to_location']  && $asc_part['status']==1 ){$sf_status = "Pending For Receive at ASP";}else if($row_loc['location_code'] == $asc_part['to_location']  && $asc_part['status']==4 ){$sf_status = "Received at ASP";}else{$sf_status="";}
	
	$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$i, $count)
			->setCellValue('B'.$i, getAnyDetails($row_loc['state_id'],"state","stateid","state_master",$link1))
			->setCellValue('C'.$i, getAnyDetails($row_loc['city_id'],"city","cityid","city_master",$link1))
			->setCellValue('D'.$i, getAnyDetails($row_loc['location_code'],"locationname","location_code","location_master",$link1))
			->setCellValue('E'.$i, $row_loc['location_code'])
			->setCellValue('F'.$i, $row_loc['customer_type'])
			->setCellValue('G'.$i, $row_loc['call_for'])
            ->setCellValue('H'.$i, $row_loc['call_type'])
			->setCellValue('I'.$i, $row_loc['warranty_status'])
			->setCellValue('J'.$i, $row_loc['job_no'])
			->setCellValue('K'.$i, " ".$row_loc['imei'])
			->setCellValue('L'.$i, " ".$row_loc['sec_imei'])
			->setCellValue('M'.$i, $row_loc['model'])
			->setCellValue('N'.$i, $row_loc['customer_name'])
			->setCellValue('O'.$i, $row_loc['contact_no'])
			->setCellValue('P'.$i, dt_format($row_loc['open_date']))
			->setCellValue('Q'.$i, dt_format($row_loc['activation']))
			->setCellValue('R'.$i, dt_format($row_loc['dop']))
			->setCellValue('S'.$i, $voc1."/".$voc2."/".$voc3)
			->setCellValue('T'.$i, getAnyDetails($row_loc['symp_code'],"symp_code","symp_code","symptom_master",$link1))
			->setCellValue('U'.$i, $pono['po_no'])
			->setCellValue('V'.$i, $statestr)
			->setCellValue('W'.$i, $partdesc)
			->setCellValue('X'.$i, dt_format($row_loc['close_date']))
			->setCellValue('Y'.$i, dt_format($row_loc['hand_date']))
			->setCellValue('Z'.$i, $challan_no['challan_no'])
			->setCellValue('AA'.$i, dt_format($info['dc_date']))
			->setCellValue('AB'.$i, $info['courier'])
			->setCellValue('AC'.$i, $info['docket_no'])
			->setCellValue('AD'.$i, $asc_ch_details['challan_no'])
			->setCellValue('AE'.$i, $sfr_part['courier'])
			->setCellValue('AF'.$i, $sfr_part['docket_no'])
			->setCellValue('AG'.$i, dt_format($sfr_part['challan_date']))
			->setCellValue('AH'.$i, getdispatchstatus($sfr_part['status']))
			->setCellValue('AI'.$i, dt_format($sfr_part['receive_date']))
			->setCellValue('AJ'.$i, $l4_challan_details['challan_no'])
			->setCellValue('AK'.$i, $sfr_part_l4['courier'])
			->setCellValue('AL'.$i, $sfr_part_l4['docket_no'])
			->setCellValue('AM'.$i, dt_format($sfr_part_l4['challan_date']))
			->setCellValue('AN'.$i, getdispatchstatus($sfr_part_l4['status']))
			->setCellValue('AO'.$i, dt_format($sfr_part_l4['receive_date']))
			->setCellValue('AP'.$i, $sf_status)
			->setCellValue('AQ'.$i, $row_loc['eng_id'])
			->setCellValue('AR'.$i, $res_st)
			->setCellValue('AS'.$i, $row_loc['remark'])
			->setCellValue('AT'.$i, $row_loc['doa_remark'])
			->setCellValue('AU'.$i, getAnyDetails($row_loc['product_id'],"product_name","product_id","product_master",$link1))
			->setCellValue('AV'.$i, getAnyDetails($row_loc['brand_id'],"brand","brand_id","brand_master",$link1))
			->setCellValue('AW'.$i, $aging)
			->setCellValue('AX'.$i,  $tat)
			->setCellValue('AY'.$i,  $row_loc['doa_bag']);
			
			$i++;	
			$count++;		
}
// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('Simple');


// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="allcall_report.xlsx"');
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
