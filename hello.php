<?php
require_once("./includes/config.php");
$des_query = "SELECT * FROM destination_master ORDER BY name ASC";
$des_res = mysqli_query($link1, $des_query);
while($des = mysqli_fetch_assoc($des_res)){
// $selected = ($sel_result['destination_id'] == $des['id']) ? 'selected' : '';
echo "<option value='{$des['id']}'>{$des['name']}</option>";
}
                                        
?>