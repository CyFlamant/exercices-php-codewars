<?php
function countBits($n) 
{
   $chaine = strval(decbin($n));
    $count = 0;
    for ($i=0;$i<strlen($chaine);$i++) {
        if ($chaine[$i] == 1) $count +=1;
    }
    return $count;
}
 ?>