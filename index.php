<?php
$multiplication=calculer($a, $b,function($c,$d){
    return $c * $d;
});
echo ("multiplication: $multiplication \n");