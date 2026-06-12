<?php
$nome = "Carlos";
$nota = -5;

if ($nota >= 60) {
echo "$nome foi aprovado com nota $nota.";
}

elseif ($nota > 40) {
echo "$nome foi está e recuperação com a nota $nota.";
}

else {
echo "$nome foi reprovado com nota $nota.";
}


if($nota > 90 && $nota < 100){ $avaliacao = 'excelente!'; }
elseif($nota > 70 && $nota <= 89){ $avaliacao = 'boa!'; }
elseif($nota > 60 && $nota <= 69){ $avaliacao = 'aprovada!'; }
elseif($nota > 40 && $nota <= 59){ $avaliacao = 'recuperação!'; }
elseif($nota >= 0 && $nota <= 39){ $avaliacao = 'reprovado!'; }
else { $avaliacao = "nota inválida.";}

echo "<br> sua classificação foi $avaliacao";

echo "<br><br> <button><a href='atendimento.php'>atendimento</a></button>";
echo "<br><br> <button><a href='/../../Calculadora_PHP/'>calculador</a></button>";


?>