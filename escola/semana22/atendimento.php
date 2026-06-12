<?php

echo " <form action='' method='POST'><br>
  Nome: <br>
  <label for='nome'></label>
  <input type='text' name='nome' required><br><br>
  Nota: <br>
  <label for='nota'></label>
  <input type='number' name='nota' required><br><br>
  Frequência: <br>
  <label for='frequencia'></label>
  <input type='number' name='frequencia' required><br><br>

  <button type='submit'>enviar</button>

</form>
";




$nome = 'Aluno';
$nota = 0;
$frequencia = 0;

if($_SERVER['REQUEST_METHOD'] == "POST") {
  $nome = $_POST['nome'] ?? 0;
  $nota = $_POST['nota'] ?? 0;
  $frequencia = $_POST['frequencia'] ?? 0;
}


/*
 if($nota >= 60 && $frequencia >= 75){
  echo "<b>$nome</b> está aprovado. Nota: $nota. Frequência: $frequencia" . "%"; }
 elseif($nota >= 60 && $frequencia < 75){
  echo "<b>$nome</b> está reprovado por frequência. Nota: $nota. Frequência: $frequencia" . "%"; }
 elseif($nota >= 40 && $nota <= 59 && $frequencia >= 75){
  echo "<b>$nome</b> está de recuperação. Nota: $nota. Frequência: $frequencia" . "%"; }
 elseif($nota < 40){
  echo "<b>$nome</b> está reprovado por nota. Nota: $nota. Frequência: $frequencia" . "%"; }
 elseif($nota > 100 || $nota < 0){
  echo "Nota inválida"; }
 elseif($frequencia > 100 || $frequencia < 0){
  echo "Frequência inválida"; }
 else { echo "Outro problema ocorreu!"; }
*/

if($frequencia >= 75 && $frequencia <= 100){
  if($nota >= 60){
    echo "<b>$nome</b> está aprovado(a). Nota: $nota. Frequência: $frequencia" . "%"; }
  elseif($nota >= 40 && $nota <= 59){
    echo "<b>$nome</b> está de recuperação. Nota: $nota. Frequência: $frequencia" . "%"; }
  elseif($nota < 40 && $nota >= 0) {
    echo "<b>$nome</b> está reprovado(a) por Nota: $nota. Frequência: $frequencia" . "%"; }
  elseif($nota > 100 || $nota < 0){
    echo "Nota inválida"; }
  else { echo "Ocorreu um problema!"; } }

elseif($frequencia < 75 && $frequencia >= 0){
  if($nota >= 60){ echo "<b>$nome</b> está reprovado(a) por frequência. Nota: $nota. Frequência: $frequencia" . "%"; }
  elseif($nota < 60 && $nota >= 0){ echo "<b>$nome</b> está reprovado(a) por Nota: $nota && Frequência: $frequencia" . "%"; } }
else{ echo "Frequência inválida: $frequencia" . "%"; }

if($nota >= 90 && $nota <= 100){ $avaliacao = 'excelente!'; }
elseif($nota >= 70 && $nota <= 89){ $avaliacao = 'boa!'; }
elseif($nota >= 60 && $nota <= 69){ $avaliacao = 'satisfatória!'; }
elseif($nota >= 40 && $nota <= 59){ $avaliacao = 'medíocre!'; }
elseif($nota >= 0 && $nota <= 39){ $avaliacao = 'insuficiente!'; }
echo "<br>A classificação da sua nota foi $avaliacao";

?>