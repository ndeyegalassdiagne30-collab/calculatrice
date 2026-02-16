<?php
function menu(){
    echo ("========MENU========");
    echo ("1 : Addition");
    echo ("2 : Soustraction");
    echo ("3 : Multiplication");
    echo ("4 : Division");
    echo ("5 : Quitter");
}
function calculer($a,$b,$operation){
    return $operation ($a,$b);
}$addition=calculer(5,4,function($c,$d){
    return $c +$d;
});
echo ("addition: $addition");
$soustraction=calculer(5,4,function($c,$d){
    return $c -$d;
});
echo ("soustraction: $soustraction");
$multiplication=calculer(5,4,function($c,$d){
    return $c * $d;
});
echo ("multiplication: $multiplication");
if ($d != 0){
   $division=calculer(5,4,function($c,$d){
    return $c / $d;
});
echo ("division: $division"); 
}
else{
    echo ("division impossible");
}

