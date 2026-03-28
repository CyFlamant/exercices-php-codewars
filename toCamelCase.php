<?php
function toCamelCase($str){
    $newStr = str_replace("_", "-", $str);
    $tableau = explode ("-", $newStr);
    for ($i=1;$i<count($tableau);$i++){
        $tableau[$i][0] = strtoupper($tableau[$i][0]);
    }
    $chaineFinale = implode($tableau);
    return $chaineFinale;
}

toCamelCase("the_Stealth-warrior");
?>