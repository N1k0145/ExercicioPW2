<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container{
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
        }

        h1{
            color: #333;
            margin-bottom: 20px;
        }

        p{
            font-size: 18px;
            color: #555;
            margin: 10px 0;
        }

        span{
            font-weight: bold;
            color: #0077ff;
        }
    </style>

</head>

<body>

<div class="container">
<h1>Dados Pessoais</h1>

<?php

//Definindo as variáveis
$var1 = "João";
$var2 = "Silva";
$varidade = 20;
$vardata_nascimento = "15/08/2005";

//Exibindo na tela com rótulos
echo "<p>Meu nome completo é: <span>$var1 $var2</span></p>";
echo "<p>A minha idade é: <span>$varidade</span></p>";
echo "<p>E a minha data de nascimento é: <span>$vardata_nascimento</span></p>";

?>

</div>

</body>
</html>