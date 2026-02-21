<?php
function menu(){
    echo ("========MENU======== \n");
    echo ("1 : Addition \n");
    echo ("2 : Soustraction \n");
    echo ("3 : Multiplication \n");
    echo ("4 : Division \n");
    echo ("5 : Quitter \n");
}
function calculer($a,$b,$operation){
    return $operation ($a,$b);
}
function saisie($message){
    $n=readline($message);
    return $n;
}

do{
    menu();
    $choix = readline("entrer votre choix: ");
    if($choix>=1 && $choix<=4){
    $a = saisie("entrer la valeur de a: ");
    $b = saisie("entrer la valeur de b: ");}
    switch($choix){
        case 1:
          $addition=calculer($a, $b, function($c,$d){
    return $c +$d;
});
echo ("addition: $addition \n");  
        break;

        case 2:
$soustraction=calculer($a,$b,function($c,$d){
    return $c -$d;
});
echo ("soustraction: $soustraction \n");
break;
case 3:
$multiplication=calculer($a, $b,function($c,$d){
    return $c * $d;
});
echo ("multiplication: $multiplication \n");
break;
case 4:
    if ($b != 0){
   $division=calculer($a, $b, function($c,$d){
    return $c / $d;
});
echo ("division: $division \n"); 
}
else{
    echo ("division impossible \n");
    break;
}
 case 5:
    echo("au revoir \n");
    break;
    default:
    echo("choix indisponible \n");
break;
    }


}
while($choix != 5);
