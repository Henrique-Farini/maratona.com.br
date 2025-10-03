<?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $a = intval($_POST['a']);
    $b = intval($_POST['b']);
    $c = intval($_POST['c']);
    if ($a != 0) {
    $delta = ($b**2) + (4*$a*$c);
    if ($delta<0) {
            echo "Não possui raizes reais";
        } 
    elseif ($delta=0) {
            $x = $b /(2*$a);
            echo "Raiz unica: $x ";
        }
    else {
            $x1 = (($delta**0.5) + (-1*$b)) /2*$a;
            $x2 = (($delta**0.5) - (-1*$b)) /2*$a;
            echo "Duas raizes reais: $x1 e $x2";
        }
    } else {
        echo "coloque uma valor diferente de 0 para a";
    }
  }
?>