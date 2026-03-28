<?php
function triple_trouble(string $one, string $two, string $three): string {
    $chaine = "";
    for ($i=0;$i<strlen($one);$i++) {
        $chaine = $chaine . $one[$i] . $two[$i] . $three[$i];
    }
    return $chaine;
}
$chaine = triple_trouble("aaa", "bbb", "ccc");
echo $chaine;
?>