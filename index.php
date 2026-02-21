<?php
 $addition=calculer($a, $b, function($c,$d){
    return $c +$d;
});
echo ("addition: $addition \n");  