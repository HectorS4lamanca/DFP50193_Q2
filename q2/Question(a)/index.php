<?php
function campurPerkataan($value1, $value2, $value3) {
    $campur =  ($value1) . ($value1) . ($value1) ;
    return $campur;
}

$boolean = true;
$string = "azfar";
$integer = 1051;

$result = campurPerkataan($boolean, $string, $integer);
echo "Result:  $boolean <br>  $string <br> $integer";   

?>