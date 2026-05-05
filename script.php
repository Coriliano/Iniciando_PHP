<?php 

//criar var e armazenar dados individualmente

$email = $_POST{'email'};
$dt_nascimento = $_POST{'dt_nascimento'};
$sexp = $_POST{'sexo'};
$estado = $_POST{'estado'};
$senha = $_POST{'senha'};

//exibir os dados

echo "seu email é" .$email;
echo "sua data de nascimento é" .$dt_nascimento;


?>