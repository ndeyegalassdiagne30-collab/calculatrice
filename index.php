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
}$addition=calculer($a,$b,function($a,$b){
    return $a +$b;
});
echo ("addition: $addition");
$soustraction=calculer($a,$b,function($a,$b){
    return $a -$b;
});
echo ("soustraction: $soustraction");
$multiplication=calculer($a,$b,function($a,$b){
    return $a * $b;
});
echo ("multiplication: $multiplication");
if ($b!= 0){
   $division=calculer($a,$b,function($a,$b){
    return $a / $b;
});
echo ("division: $division"); 
}
else{
    echo ("division impossible");
}


do{
    menu();
$choix = readline("entrer votre choix");
$a = readline("entrer la valeur de a");
$b = readline("entrer la valeur de b");

switch($choix){
    case 1:
       $resultat= calculer($a,$b,$addition);
        break;
     case 2:
          
        case 5:
            echo("au revoir\n");
        break;
        default:
        echo("choix indisponible");
}






}
while( $choix != 5);