<?php

function coutLetter($alpha){

    $lowerCase = strtolower($alpha);
    $storeChar = [];
    
    for($i=0; $i<strlen($lowerCase); $i++){
        $char = $lowerCase[$i]; 
      
        if(($char >= 'a') && ($char <= 'z')){
            echo "storeChar :: ", $storeChar[$char];
            if(!empty($storeChar[$char])){
                $storeChar[$char]++;
            } else {
                $storeChar[$char] = 1;
            }
        }
    }
    // return $storeChar;
    
}
$str = "Hello World";
$letter = coutLetter($str);
// echo'<pre>';print_r($letter);



/* ---------------------------- Using pre defined function ------------------------------ */


/* function coutLetter($letter){
    $letter     = strtolower(($letter));
    $char       = str_split($letter);
    $alphabet   = array_count_values(array_filter($char, function($c){
        return ctype_alpha($c);
    }));
    
    return $alphabet;
}

$str = 'hello world';
$letter = coutLetter($str);

echo'<pre>';print_r($letter); */