<?php
function spinWords(string $str) {
  $tableau = explode(" ", $str);
  foreach ($tableau as $i => $element) {
    if (strlen($element)>4) {
      $newStr = "";
      for ($j=strlen($element)-1;$j>=0;$j--) {
        $newStr = $newStr . $element[$j];
        $tableau[$i] = $newStr;
      }
    }
  }
return implode (" ", $tableau);
}
spinWords("bonjour tout le monde");
// Write a function that takes in a string of one or more words, and returns the same string, but with all words that have five or more letters reversed (just like the name of this kata). Strings passed in will consist of only letters and spaces. Spaces will be included only when more than one word is present.
 ?>
