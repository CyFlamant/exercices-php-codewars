<?php
function solution($str) {
  $tableau = [];
  if (strlen($str)%2==0) $pair = true;
  else $pair = false;
  if ($pair) {
    for ($i=0;$i<strlen($str);$i=$i+2) {
      $chaine = $str[$i] . $str[$i+1];
      array_push($tableau, $chaine);
    }
    return $tableau;
  }
  else {
    for ($i=0;$i<strlen($str)-1;$i=$i+2) {
      $chaine = $str[$i] . $str[$i+1];
      array_push($tableau, $chaine);
    }
    $chaine = $str[strlen($str)-1] . '_';
    array_push($tableau, $chaine);
    return $tableau;    
  }
  }
 ?>
