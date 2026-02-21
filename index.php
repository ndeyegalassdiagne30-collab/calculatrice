<?php
$soustraction=calculer($a,$b,function($c,$d){
    return $c -$d;
});
echo ("soustraction: $soustraction \n");