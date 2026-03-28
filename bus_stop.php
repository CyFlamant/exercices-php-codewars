<?php
function number(array $bus_stops): int {
    $nbPassagers = 0;
    for($i=0;$i<count($bus_stops);$i++) {
        $nbPassagers += $bus_stops[i][0];
        $nbPassagers -= $bus_stops[i][0];
    }
    return $nbPassagers;
}
// ([[3, 0], [9, 1], [4, 8], [12, 2], [6, 1], [7, 8]]
 ?>

 function number($bus_stops) {
  $in_bus = 0;
  
  foreach( $bus_stops as $bus_stop )
  {
    $in_bus +=  $bus_stop[0] - $bus_stop[1];
  } 
  
  return $in_bus;
  
}