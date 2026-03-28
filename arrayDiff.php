<?php
function arrayDiff($a, $b) {
  foreach ($a as $i => $eltA) {
    foreach ($b as $eltB){
      if ($eltA == $eltB) {
        unset($a[$i]);
      }
    }
  }
  $tableau = [];
  foreach ($a as $eltA) {
    array_push($tableau, $eltA);
  }
  return $tableau;
}
arrayDiff([1,2],[1]);
 ?>
