<?php
if ($b != 0){
   $division=calculer($a, $b, function($c,$d){
    return $c / $d;
});
echo ("division: $division \n"); 
}