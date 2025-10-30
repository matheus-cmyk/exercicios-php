<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            margin: 0 auto;
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>

        <?php
        // 1. Soma de dois números
        echo "<div class='exercicio'><h3>1. Soma de dois números</h3>";
        $a = 10; $b = 25;
        echo "<p>Valores: <code>$a</code> e <code>$b</code></p>";
        echo "<div class='resultado'>Soma: <strong>" . ($a + $b) . "</strong></div></div>";

        // 2. Média aritmética
        echo "<div class='exercicio'><h3>2. Média aritmética</h3>";
        $n1 = 7; $n2 = 8; $n3 = 9;
        $media = ($n1 + $n2 + $n3) / 3;
        echo "<p>Notas: <code>$n1, $n2, $n3</code></p>";
        echo "<div class='resultado'>Média: <strong>" . number_format($media, 2) . "</strong></div></div>";

        // 3. Área do triângulo
        echo "<div class='exercicio'><h3>3. Área do triângulo</h3>";
        $base = 10; $altura = 5;
        $area = ($base * $altura) / 2;
        echo "<p>Base: $base | Altura: $altura</p>";
        echo "<div class='resultado'>Área: <strong>$area</strong></div></div>";

        // 4. Positivo, negativo ou zero
        echo "<div class='exercicio'><h3>4. Positivo, Negativo ou Zero</h3>";
        $num = -3;
        $tipo = ($num > 0) ? "Positivo" : (($num < 0) ? "Negativo" : "Zero");
        echo "<p>Número: $num</p>";
        echo "<div class='resultado'>Tipo: <strong>$tipo</strong></div></div>";

        // 5. Par ou ímpar
        echo "<div class='exercicio'><h3>5. Par ou Ímpar</h3>";
        $n = 11;
        echo "<p>Número: $n</p>";
        echo "<div class='resultado'>O número é: <strong>" . ($n % 2 == 0 ? "Par" : "Ímpar") . "</strong></div></div>";

        // 6. Maior de dois números
        echo "<div class='exercicio'><h3>6. Maior de dois números</h3>";
        $x = 9; $y = 12;
        $maior = ($x > $y) ? $x : $y;
        echo "<p>Valores: $x e $y</p>";
        echo "<div class='resultado'>Maior número: <strong>$maior</strong></div></div>";

        // 7. Tabuada
        echo "<div class='exercicio'><h3>7. Tabuada</h3>";
        $tab = 7;
        echo "<p>Tabuada do $tab:</p><div class='resultado'>";
        for ($i = 1; $i <= 10; $i++) echo "$tab x $i = <strong>" . ($tab*$i) . "</strong><br>";
        echo "</div></div>";

        // 8. Contagem regressiva
        echo "<div class='exercicio'><h3>8. Contagem regressiva</h3>";
        echo "<div class='resultado'>";
        for ($i = 10; $i >= 1; $i--) echo "<strong>$i </strong>";
        echo "</div></div>";

        // 9. Fatorial
        echo "<div class='exercicio'><h3>9. Fatorial</h3>";
        $num = 5; $fat = 1;
        for ($i = 1; $i <= $num; $i++) $fat *= $i;
        echo "<p>Número: $num</p>";
        echo "<div class='resultado'>Fatorial: <strong>$fat</strong></div></div>";

        // 10. Celsius para Fahrenheit
        echo "<div class='exercicio'><h3>10. Conversão Celsius → Fahrenheit</h3>";
        $c = 30; $f = ($c * 9/5) + 32;
        echo "<p>$c °C = <strong>$f °F</strong></p></div>";

        // 11. Classificação de nota
        echo "<div class='exercicio'><h3>11. Classificação de Nota</h3>";
        $nota = 8.5;
        if ($nota >= 7) $class = "Aprovado";
        elseif ($nota >= 5) $class = "Recuperação";
        else $class = "Reprovado";
        echo "<p>Nota: $nota</p>";
        echo "<div class='resultado'>Situação: <strong>$class</strong></div></div>";

        // 12. Dia da semana (switch)
        echo "<div class='exercicio'><h3>12. Dia da Semana</h3>";
        $dia = 3;
        switch($dia){
            case 1: $nome = "Domingo"; break;
            case 2: $nome = "Segunda"; break;
            case 3: $nome = "Terça"; break;
            case 4: $nome = "Quarta"; break;
            case 5: $nome = "Quinta"; break;
            case 6: $nome = "Sexta"; break;
            case 7: $nome = "Sábado"; break;
            default: $nome = "Inválido";
        }
        echo "<div class='resultado'>Hoje é: <strong>$nome</strong></div></div>";

        // 13. Calculadora simples
        echo "<div class='exercicio'><h3>13. Calculadora Simples</h3>";
        $op = "+"; $a = 8; $b = 4;
        switch($op){
            case "+": $res = $a + $b; break;
            case "-": $res = $a - $b; break;
            case "*": $res = $a * $b; break;
            case "/": $res = $b != 0 ? $a / $b : "Erro"; break;
            default: $res = "Operação inválida";
        }
        echo "<p>$a $op $b</p>";
        echo "<div class='resultado'>Resultado: <strong>$res</strong></div></div>";

        // 14. Ano bissexto
        echo "<div class='exercicio'><h3>14. Ano Bissexto</h3>";
        $ano = 2024;
        $bissexto = ($ano % 4 == 0 && $ano % 100 != 0) || ($ano % 400 == 0);
        echo "<div class='resultado'>$ano é: <strong>" . ($bissexto ? "Bissexto" : "Não bissexto") . "</strong></div></div>";

        // 15. Sequência de Fibonacci
        echo "<div class='exercicio'><h3>15. Sequência de Fibonacci</h3>";
        $n1 = 0; $n2 = 1;
        echo "<div class='resultado'><strong>$n1 $n2</strong> ";
        for ($i = 3; $i <= 10; $i++) {
            $next = $n1 + $n2;
            echo "<strong>$next </strong>";
            $n1 = $n2;
            $n2 = $next;
        }
        echo "</div></div>";

        // 16. Soma dos pares até 100
        echo "<div class='exercicio'><h3>16. Soma dos pares até 100</h3>";
        $soma = 0;
        for ($i = 2; $i <= 100; $i+=2) $soma += $i;
        echo "<div class='resultado'>Soma: <strong>$soma</strong></div></div>";

        // 17. Potência e raiz
        echo "<div class='exercicio'><h3>17. Potência e Raiz Quadrada</h3>";
        $n = 9;
        echo "<p>Número: $n</p>";
        echo "<div class='resultado'>Potência (²): <strong>" . pow($n,2) . "</strong><br>Raiz: <strong>" . sqrt($n) . "</strong></div></div>";

        // 18. Número primo
        echo "<div class='exercicio'><h3>18. Verificação de Número Primo</h3>";
        $n = 13; $ehPrimo = true;
        if ($n < 2) $ehPrimo = false;
        for ($i = 2; $i <= sqrt($n); $i++) if ($n % $i == 0) $ehPrimo = false;
        echo "<div class='resultado'>$n é <strong>" . ($ehPrimo ? "Primo" : "Não primo") . "</strong></div></div>";

        // 19. Média ponderada
        echo "<div class='exercicio'><h3>19. Média Ponderada</h3>";
        $nota1=8; $nota2=7; $nota3=9;
        $peso1=2; $peso2=3; $peso3=5;
        $mediaP = (($nota1*$peso1)+($nota2*$peso2)+($nota3*$peso3))/($peso1+$peso2+$peso3);
        echo "<p>Notas: $nota1, $nota2, $nota3</p>";
        echo "<div class='resultado'>Média ponderada: <strong>" . number_format($mediaP,2) . "</strong></div></div>";

        // 20. Converter segundos em horas:minutos:segundos
        echo "<div class='exercicio'><h3>20. Conversão de Segundos</h3>";
        $seg = 3665;
        $h = intdiv($seg,3600);
        $m = intdiv($seg%3600,60);
        $s = $seg%60;
        echo "<p>Segundos: $seg</p>";
        echo "<div class='resultado'><strong>$h h : $m m : $s s</strong></div></div>";
        ?>
    </div>
</body>
</html>
