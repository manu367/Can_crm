<?php
require_once("../includes/config.php");
$docid=base64_decode($_REQUEST['refid']);
////////////////////////////////////////// fetching datta from master table///////////////////////////////////////////////
// echo "select * from billing_master where challan_no='".$docid."'  and po_type in ('PNA','PO','Opening Stock')";
// die;
$po_sql="select * from billing_master where challan_no='".$docid."'  and po_type in ('PNA','PO','Opening Stock','P2C')";
$po_res=mysqli_query($link1,$po_sql);
$po_row=mysqli_fetch_assoc($po_res);

$msg="";
///// after hitting receive button ///
if($_POST)
{
	barCheck($link1);
	if ($_POST['upd']=='Receive')
	{
		$ref_no=base64_decode($_POST['refno']);
		////////////////   update by priya on 19 july to block multiple entry ////////////////////////////////////////////////////////////
		$messageIdent_rec = md5($_SESSION['asc_code'] . $ref_no . $_POST['upd']);
		//and check it against the stored value:
		$sessionMessageIdent_rec = isset($_SESSION['messageIdent_rec'])?$_SESSION['messageIdent_rec']:'';
		//echo "qwerw";
		if($messageIdent_rec!=$sessionMessageIdent_rec){//if its different:          
			//save the session var:
			$_SESSION['messageIdent_rec'] = $messageIdent_rec;
			//echo "asfradsfsdfds";
			////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////		
			mysqli_autocommit($link1, false);
			$flag = true;
			$error_msg="";
			////// fetching data from data table//////////////////////////////////////////////////////////////////////////////////////////
			$sql_po_data="select * from billing_product_items where challan_no='".$ref_no."'";
			$res_poData=mysqli_query($link1,$sql_po_data)or die("error1".mysqli_error());
			while($row_poData=mysqli_fetch_assoc($res_poData)){

				///// initialize posted variables
				$reqqty="req_qty".$row_poData['id'];
				$okqty="ok_qty".$row_poData['id'];
				$damageqty="broken".$row_poData['id'];
				$missqty="miss_qty".$row_poData['id'];
				///// update stock in  client inventory //
				$tot_qty=$_POST[$okqty]+$_POST[$damageqty]+$_POST[$missqty];
				if(mysqli_num_rows(mysqli_query($link1,"select partcode from client_inventory where partcode='".$row_poData['partcode']."' and location_code='".$po_row['to_location']."'"))>0){
					///if product is exist in inventory then update its qty 
					// echo "update client_inventory set $row_poData[stock_type]=$row_poData[stock_type]+'".$_POST[$okqty]."',broken=broken+'".$_POST[$damageqty]."',missing=missing+'".$_POST[$missqty]."',in_transit =in_transit - '".$_POST[$okqty]."',updatedate='".$datetime."' where partcode='".$row_poData['partcode']."' and location_code='".$po_row['to_location']."'";
					$result=mysqli_query($link1,"update client_inventory set $row_poData[stock_type]=$row_poData[stock_type]+'".$_POST[$okqty]."',broken=broken+'".$_POST[$damageqty]."',missing=missing+'".$_POST[$missqty]."',in_transit =in_transit -'".$tot_qty."',updatedate='".$datetime."' where partcode='".$row_poData['partcode']."' and location_code='".$po_row['to_location']."'");
				}		
				else{			
					//// if product is not exist then add in inventory
					$result=mysqli_query($link1,"insert into client_inventory set location_code='".$po_row['to_location']."',partcode='".$row_poData['partcode']."',$row_poData[stock_type]='".$_POST[$okqty]."',broken='".$_POST[$damageqty]."',missing='".$_POST[$missqty]."',updatedate='".$datetime."'");
				}
				//// check if query is not executed
				if (!$result) {
					$flag = false;
					$error_msg = "Error details1: " . mysqli_error($link1) . ".";
				}
				////// insert in stock ledger////
				### CASE 1 if user enter somthing in ok qty
				if($_POST[$okqty]!="" && $_POST[$okqty]!=0 && $_POST[$okqty]!=0.00){
					$flag=stockLedger($ref_no,$today,$row_poData['partcode'],$po_row['to_location'],$po_row['from_location'],"IN","OK","Stock In","Receive",$_POST[$okqty],$row_poData['price'],$_SESSION['userid'],$today,$currtime,$ip,$link1,$flag);
					$res_fifo=mysqli_query($link1,"insert into  fifo_list set location_code='".$row_poData['to_location']."',partcode='".$row_poData['partcode']."',challan_no='".$ref_no."',pty_receive_date='".$today."',okqty='".$_POST[$okqty]."',type='PO',ref_sno='".$row_poData['id']."',price='".$row_poData['price']."',sale_date='".$po_row['sale_date']."',document_type='".$po_row['document_type']."' ");

					//// check if query is not executed
					if (!$res_fifo) {
						$flag = false;
						$error_msg = "Error details Fifo: " . mysqli_error($link1) . ".";
					}	

				}
				### CASE 2 if user enter somthing in damage qty
				if($_POST[$damageqty]!="" && $_POST[$damageqty]!=0 && $_POST[$damageqty]!=0.00){
					$flag=stockLedger($ref_no,$today,$row_poData['partcode'],$po_row['to_location'],$po_row['from_location'],"IN","DAMAGE","Stock In","Receive",$_POST[$damageqty],$row_poData['price'],$_SESSION['userid'],$today,$currtime,$ip,$link1,$flag);
				}
				### CASE 3 if user enter somthing in missing qty
				if($_POST[$missqty]!="" && $_POST[$missqty]!=0 && $_POST[$missqty]!=0.00){
					$flag=stockLedger($ref_no,$today,$row_poData['partcode'],$po_row['to_location'],$po_row['from_location'],"IN","MISSING","Stock In","Receive",$_POST[$missqty],$row_poData['price'],$_SESSION['userid'],$today,$currtime,$ip,$link1,$flag);
				}
				///// update data table		   
				$result=mysqli_query($link1,"update billing_product_items set okqty='".$_POST[$okqty]."',broken='".$_POST[$damageqty]."',missing='".$_POST[$missqty]."' where id='".$row_poData['id']."'");
				//// check if query is not executed
				if (!$result) {
					$flag = false;
					$error_msg = "Error details2: " . mysqli_error($link1) . ".";
				}
				//// update substatus of jobsheet data 
				if($row_poData['job_no']!="" && $_POST[$okqty]>0){
					$rs_job=mysqli_query($link1,"select status from jobsheet_data where job_no ='".$row_poData['job_no']."'") or die(mysqli_error());	
					$row_job=mysqli_fetch_assoc($rs_job);	
					if($row_job['status']=='3'){				


						$result2 = mysqli_query($link1," update jobsheet_data set sub_status = '34'  where job_no ='".$row_poData['job_no']."'");
						//// check if query is not executed
						if (!$result2) {
							$flag = false;
							$err_msg = "Error details2.0: " . mysqli_error($link1) . ".";
						}
						///// entry in call/job  history
						$flag = callHistory($row_poData['job_no'],$_SESSION['asc_code'],"34","PNA Part Received","Part Received",$_SESSION['userid'],"","","","",$ip,$link1,$flag);
					}}
			}//// close while loop
			//// Update status in  master table
			//echo "update billing_master set status='4',receive_date='".$today."',rcv_rmk='".$_POST['rcv_rmk']."'  where challan_no ='".$ref_no."' ";
			$result3=mysqli_query($link1,"update billing_master set status='4',receive_date='".$today."',rcv_rmk='".$_POST['rcv_rmk']."'  where challan_no ='".$ref_no."' ");
			//// check if query is not executed
			if (!$result3) {
				$flag = false;
				$error_msg = "Error details3: " . mysqli_error($link1) . ".";
			}
			////// insert in activity table////
			$flag=dailyActivity($_SESSION['userid'],$ref_no,"Stock In","RECEIVE",$ip,$link1,$flag);

			///// check both master and data query are successfully executed
			if ($flag) {
				mysqli_commit($link1);
				$msg="Stock is successfully received against ".$docid;
				$cflag="success";
				$cmsg="Success";
			} else {
				mysqli_rollback($link1);
				$cflag="danger";
				$cmsg="Failed";
				$msg = "Request could not be processed. Please try again. ".$error_msg;
			} 
			mysqli_close($link1);
			///// move to parent page
			header("location:inventory_stock_in.php?msg=".$msg."&chkflag=".$cflag."&chkmsg=".$cmsg."".$pagenav);
			exit;
		}else{
			$cflag = "danger";
			$cmsg = "Failed";
			$msg = "Refresh or Re-Submittion is not Allowed: " . mysqli_error($link1) . ".";
			header("location:inventory_stock_in.php?msg=".$msg."&chkflag=".$cflag."&chkmsg=".$cmsg."".$pagenav);
			exit; 
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?=siteTitle?></title>
 <script src="../js/jquery.js"></script>
 <link href="../css/font-awesome.min.css" rel="stylesheet">
 <link href="../css/abc.css" rel="stylesheet">
 <script src="../js/bootstrap.min.js"></script>
 <link href="../css/abc2.css" rel="stylesheet">
 <link rel="stylesheet" href="../css/bootstrap.min.css">
 <script type="text/javascript">
$(document).ready(function(){
    $("#frm2").validate();
});
</script>
<script type="text/javascript" src="../js/jquery.validate.js"></script>
<script type="text/javascript">
function checkRecQty(a){
	var reqqty=0;
	var okqty=0;
	var damageqty=0;
	//// check requested qty
    if(document.getElementById("req_qty"+a).value==""){
       reqqty=0;
	}else{
	   reqqty=parseInt(document.getElementById("req_qty"+a).value);
	}
	//// check enter ok qty
    if(document.getElementById("ok_qty"+a).value==""){
       okqty=0;
    }else{
       okqty=parseInt(document.getElementById("ok_qty"+a).value);
    }
	//// check enter damage qty
    if(document.getElementById("broken"+a).value==""){
       damageqty=0;
    }else{
       damageqty=parseInt(document.getElementById("broken"+a).value);
    }
	//// check enter qty should not be greater than requested qty
    if(reqqty < (okqty + damageqty)){
       alert("Ok Qty & Damage Qty can not more than requested Qty!");
		document.getElementById("miss_qty"+a).value=0;
		document.getElementById("broken"+a).value=0;
		//document.getElementById("ok_qty"+a).focus();
		document.getElementById("upd").disabled=true;
    }else{
		document.getElementById("miss_qty"+a).value=(reqqty - (okqty + damageqty));
		document.getElementById("miss_qty"+a).focus();
		document.getElementById("upd").disabled=false;
	}
}
</script>
<script type="text/javascript" src="../js/common_js.js"></script>
</head>
<body>
<div class="container-fluid">
 <div class="row content">
	<?php 
    include("../includes/leftnavemp2.php");
    ?>
   <div class="<?=$screenwidth?> tab-pane fade in active">
      <h2 align="center"><i class="fa fa-inbox"></i> Stock In Receive</h2><br/>
   <div class="panel-group">
   <form id="frm2" name="frm2" class="form-horizontal" onsubmit="return really('receive')" action="" method="post">
    <div class="panel panel-info table-responsive">
        <div class="panel-heading">Party Information</div>
         <div class="panel-body">
          <table class="table table-bordered" width="100%">
            <tbody>
              <tr>
                <td width="20%"><label class="control-label">From </label></td>
                <td width="30%"><?php echo $po_row["bill_from"]."(".$po_row['from_location'].")";?></td>
                <td width="20%"><label class="control-label">To</label></td>
                <td width="30%"><?php echo $po_row["bill_to"]."(".$po_row['to_location'].")";?></td>
              </tr>
              <tr>
                <td><label class="control-label">From Address</label></td>
                <td><?php echo $po_row['from_addrs'];?></td>
                <td><label class="control-label">To Address</label></td>
                <td><?php echo $po_row['to_addrs'];?></td>
              </tr>
              <tr>
                <td><label class="control-label">Document No.</label></td>
                <td><?php echo $po_row['challan_no'];?></td>
                <td><label class="control-label">Document Date</label></td>
                <td><?php echo dt_format($po_row['sale_date']);?></td>
              </tr>  
				<tr>
					<td><label class="control-label">Status</label></td>
					<td><?php echo getdispatchstatus($po_row['status']);?></td>
					<td><label class="control-label"></label></td>
					<td></td>
				</tr>
				
				<tr>
					<td><label class="control-label">Image Attachement</label></td>
					<td>
						<?php
						if($po_row['attach_a'] != "")
						{
						?>
						<div style="max-width:100%;margin:0px auto;">
							<img src="<?=$po_row['attach_a'];?>" alt="Attachement" style="display:block;max-width:inherit;margin:0px auto">
							<button type="button" class="btn btn-primary" name="" id="" onclick= "window.open('<?=$po_row['attach_a'];?>', '_blank');" title="View" style="width:100%;margin-top:5px;background:#33b767;border-color:#149b49;"><i class="fa fa-external-link" style="color:#fff;" aria-hidden="true"></i> View</button>
						</div>
						<?php
						}
						else
						{
							echo "-";
						}
						?>					
					</td>
					<td><label class="control-label">Video Attachement</label></td>
					<td>
						<?php
						if($po_row['attach_b'] != "")
						{
						?>
						<video width="720" height="240" controls style="max-width:100%;margin:0px auto;background:#000;">
							<source src="<?=$po_row['attach_b'];?>" type="video/mp4">
							Your browser does not support the video tag.
						</video>
						<button type="button" class="btn btn-primary" name="" id="" onclick= "window.open('<?=$po_row['attach_b'];?>', '_blank');" title="View" style="width:100%;background:#33b767;border-color:#149b49;"><i class="fa fa-external-link" style="color:#fff;" aria-hidden="true"></i> View</button>
						<?php
						}
						else
						{
							echo "-";
						}
						?>
					</td>
				</tr>
				
            </tbody>
          </table>
        </div><!--close panel body-->
    </div><!--close panel-->
    <div class="panel panel-info table-responsive">
      <div class="panel-heading">Items Information</div>
      <div class="panel-body">
       <table class="table table-bordered" width="100%">
            <thead>
              <tr>
                <th width="3%" rowspan="2" style="text-align:center">#</th>
                <th width="35%" rowspan="2" style="text-align:center">Part Description</th>
				<th width="8%" rowspan="2" style="text-align:center">HSN Code</th>
                <th width="9%" rowspan="2" style="text-align:center">Dispatched Qty</th>
                <th colspan="3" style="text-align:center">Receive Qty</th>
                </tr>
              <tr>
                <th style="text-align:center" width="15%">Ok</th>
                <th style="text-align:center" width="15%">Damage</th>
                <!-- <th style="text-align:center" width="15%">Missing</th> -->
                </tr>
            </thead>
            <tbody>
            <?php
			$i=1;
			$podata_sql="select * from billing_product_items where challan_no='".$docid."' ";
			$podata_res=mysqli_query($link1,$podata_sql);
			while($podata_row=mysqli_fetch_assoc($podata_res)){
			?>
              <tr>
                <td><?=$i?></td>
                <td><?=$podata_row['part_name'];?></td>
				 <td style="text-align:right"><?=$podata_row['hsn_code'];?></td>
				  <td style="text-align:right"><?=$podata_row['qty']?><input type="hidden" name="req_qty<?=$podata_row['id']?>" id="req_qty<?=$i?>" value="<?=$podata_row['qty'];?>"></td>        
                <td align="right"><input type="text" class="digits form-control" readonly style="width:100px;text-align:right" name="ok_qty<?=$podata_row['id']?>" id="ok_qty<?=$i?>"  autocomplete="off" value="<?php echo round($podata_row['okqty'])?>"  required onBlur="checkRecQty('<?=$i?>');myFunction(this.value,'<?=$i?>','ok_qty');"></td>
                <td align="right"><input type="text" class="digits form-control" readonly style="width:100px;text-align:right" name="broken<?=$podata_row['id']?>" id="broken<?=$i?>"  autocomplete="off" value="<?php echo round($podata_row['broken'])?>"  required onBlur="checkRecQty('<?=$i?>');myFunction(this.value,'<?=$i?>','broken');"></td>
                <!-- <td align="right"><input type="text" class="digits form-control" readonly style="width:100px;text-align:right;" name="miss_qty<?=$podata_row['id']?>" id="miss_qty<?=$i?>" value="<?php echo round($podata_row['missing'])?>"   autocomplete="off" readonly></td> -->
                </tr>
              
            <?php
			$i++;
			}
			?>
            <tr>
                <td colspan="4" align="right"><strong>Receive Remark <span style="color:#F00">*</span></strong></td>
                <td colspan="3"><textarea name="rcv_rmk" id="rcv_rmk" class="form-control required" style="resize:none;width:300px;" required></textarea></td>
                </tr>
            <tr>
              <td colspan="7" align="center"><input type="submit" class="btn<?=$btncolor?>" name="upd" id="upd" value="Receive" title="Receive">&nbsp;
                    <input name="refno" id="refno" type="hidden" value="<?=base64_encode($po_row['challan_no'])?>"/>
                   <input title="Back" type="button" class="btn<?=$btncolor?>" value="Back" onClick="window.location.href='inventory_stock_in.php?<?=$pagenav?>'"></td>
              </tr>
            </tbody>
          </table>
      </div><!--close panel body-->
    </div><!--close panel-->
    </form>
  </div><!--close panel group-->
 </div><!--close col-sm-9-->
</div><!--close row content-->
</div><!--close container-fluid-->
<?php
include("../includes/footer.php");
include("../includes/connection_close.php");
?>
</body>
</html>