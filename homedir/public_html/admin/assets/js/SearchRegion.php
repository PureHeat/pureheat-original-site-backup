<?php
/** Search city based on country
* @author : Prem Tiwair <www.freewebmentor.com>
*/

#include database configuration file
require_once('config.php');
$city_id = $_GET['city_id'];
$zones_data=mysqli_query($con,"SELECT * FROM zone where city_id = $city_id ORDER BY zone");
$zones = array();
while($zone = mysqli_fetch_assoc($zones_data)){
	array_push($zones, $zone);
}
print_r(json_encode($zones));

?>