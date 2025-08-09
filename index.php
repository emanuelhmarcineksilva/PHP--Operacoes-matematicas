<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operações Matemáticas</title>
</head>
<body>
    <?php 
    $_resultado_abs = abs(-500); //esse abs é absoluto, ele é como o módulo, tira o sinal e mostra só o número

    print("A resposta do valor absoluto é " . $_resultado_abs . ". É basicamente módulo pois ele não mostra o sinal!");

    $_resultado_convert_8 = base_convert(252, 10, 8); // Aqui você converte um numero para a base que vc quiser, primerio é o número que vc quer converter, depois a base que ele esta e para qual quer que ele seja convertido
    $_resultado_convert_16 = base_convert(252, 10, 16);
    $_resultado_convert_2 = base_convert(252, 10, 2);
    print("<br>A conversão do número 252 para a base 8 (octal), resulta no número " . $_resultado_convert_8 . ". E para a base 16 (exadecimal) é " . $_resultado_convert_16 . ". E para binário " . $_resultado_convert_2);

    $_div = 5/2;
    $_div_inteiro = intdiv(5, 2);
    $_div_resto = 5%2;

    echo("<br><p>Aqui iremos para divisões. 5 / 2</p>");

    print("Resultado divisão normal (5/2), <b>" . $_div . "</b>. Resultado divisão inteira ( intdiv(5, 2) ), <b>" . $_div_inteiro . "</b>. Resultado resto da divisão (5%2), <b>" . $_div_resto . "</b>");


    $_menor = min(8,3,9,2,4,0,2,7,5,8,3,6,7);
    $_maior = max(8,3,9,2,4,0,2,7,5,8,3,6,7);

    echo("<p>Para ver o menor e maior valor usamos 'min()' e 'max()', e colocamos quantos argumentos quisermos dentro ex: </p>");

    print("<p>Menor valor entre '8,3,9,2,4,0,2,7,5,8,3,6,7' = " . $_menor);
    print("<p>Maior valor entre '8,3,9,2,4,0,2,7,5,8,3,6,7' = " . $_maior);

    $_pi = pi();
    echo("<br><p>Para declarar o valor de pi é só usar ou 'pi()' ou a constante (em letras maiúsculas pois é constante) 'M_PI'");

    print("Usando 'pi()' " . $_pi . " Usando 'M_Pi' " . M_PI);


    echo("<p>Potência 5²</p>");

    $_potencia = 5 ** 2;
    $_potencia_pow = pow(5,2);

    print("<p>Para potência se usa '5**2' ou 'pow(5,2)' mas perde a orde de precedencia para arrumar coloque parênteses</p>");

    echo("<p>Para seno, coseno e tangente se usa 'sen()', 'cos()' e 'tan()'</p>");

    echo("<p>Para raiz quadrada usa 'sqrt(100)' ou eleva a meio '100 ** (1/2), para raiz cúbica '1000 ** (1/3)'.'</p>")
    ?>
</body>
</html>