<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // =========================
    // RECEBE OS DADOS
    // =========================

    $nome = $_POST["txtNome"];


    /*
    O valor chega no formato brasileiro.

    Exemplo:

    1.234,56

    Primeiro removemos o ponto dos milhares:

    1.234,56 → 1234,56

    Depois trocamos a vírgula pelo ponto:

    1234,56 → 1234.56

    Assim o PHP consegue interpretar
    corretamente o valor como número.
    */


    $valorCompra = str_replace(
        ".",
        "",
        $_POST["txtValorCompra"]
    );


    $valorCompra = str_replace(
        ",",
        ".",
        $valorCompra
    );


    $valorCompra = floatval($valorCompra);


    // =========================
    // LIMITE DO VALOR
    // =========================

    if ($valorCompra > 999999.99) {

        ?>

        <!DOCTYPE html>
        <html lang="pt-BR">

        <head>

            <meta charset="UTF-8">

            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            >

            <title>
                Valor inválido - Madeira & Cia
            </title>

            <link
                rel="stylesheet"
                href="style.css"
            >

        </head>

        <body>


            <!-- =========================
                 CABEÇALHO
            ========================== -->

            <header>

                <h1>
                    🌳 Madeira & Cia 🌳
                </h1>

                <p>
                    🎉 Promoção de Aniversário 🎉
                </p>

                <span class="slogan">
                    Damos um pau na concorrência!
                </span>

            </header>


            <!-- =========================
                 MENSAGEM DE ERRO
            ========================== -->

            <main class="container">

                <section class="card resultado">


                    <div class="logo">
                        ⚠️
                    </div>


                    <h1>
                        Ops! Valor muito alto
                    </h1>


                    <p class="saudacao">

                        O valor máximo permitido
                        para a compra é:

                    </p>


                    <!-- VALOR MÁXIMO -->

                    <div class="valor-final">

                        <span>
                            Valor máximo
                        </span>

                        <strong>
                            R$ 999.999,99
                        </strong>

                    </div>


                    <p class="descricao">

                        Por favor, volte para a tela
                        anterior e informe um valor
                        dentro do limite.

                    </p>


                    <!-- BOTÃO VOLTAR -->

                    <a
                        href="index.html"
                        class="botao-voltar"
                    >
                        ← Voltar
                    </a>


                </section>

            </main>


            <!-- =========================
                 FOOTER PICA-PAU
            ========================== -->

            <footer class="footer-picapau">

                <p>
                    🪵 Obrigado por comprar na Madeira & Cia! 🪵
                </p>


                <a
                    href="https://www.youtube.com/watch?v=oqUtGvg40CM"
                    target="_blank"
                    title="Clique aqui 👀"
                >

                    <img
                        src="picapau.jpg"
                        alt="Pica-Pau"
                    >

                </a>

            </footer>


        </body>

        </html>

        <?php

        exit;

    }


    // =========================
    // FORMA DE PAGAMENTO
    // =========================

    $formaPagamento =
        $_POST["cmbPag"];


    // =========================
    // INICIALIZA AS VARIÁVEIS
    // =========================

    $desconto = 0;

    $percentualDesconto = 0;

    $nomePagamento = "";


    // =========================
    // VERIFICA O PAGAMENTO
    // =========================


    if ($formaPagamento == "pix") {

        // PIX possui 10% de desconto

        $percentualDesconto = 10;

        $desconto =
            $valorCompra * 0.10;

        $nomePagamento =
            "PIX";


    } elseif ($formaPagamento == "boleto") {

        // Boleto possui 8% de desconto

        $percentualDesconto = 8;

        $desconto =
            $valorCompra * 0.08;

        $nomePagamento =
            "Boleto bancário";


    } elseif ($formaPagamento == "cartaoCredito") {

        // Cartão de crédito não possui desconto

        $percentualDesconto = 0;

        $desconto = 0;

        $nomePagamento =
            "Cartão de crédito";


    } elseif ($formaPagamento == "cartaoDebito") {

        // Cartão de débito não possui desconto

        $percentualDesconto = 0;

        $desconto = 0;

        $nomePagamento =
            "Cartão de débito";


    } elseif ($formaPagamento == "dinheiro") {

        // Dinheiro possui 10% de desconto

        $percentualDesconto = 10;

        $desconto =
            $valorCompra * 0.10;

        $nomePagamento =
            "Dinheiro";


    } else {

        echo "Forma de pagamento inválida.";

        exit;

    }


    // =========================
    // CALCULA O VALOR FINAL
    // =========================

    $valorFinal =
        $valorCompra - $desconto;


    // =========================
    // FORMATA OS VALORES
    // =========================

    $valorCompraFormatado =
        number_format(
            $valorCompra,
            2,
            ',',
            '.'
        );


    $descontoFormatado =
        number_format(
            $desconto,
            2,
            ',',
            '.'
        );


    $valorFinalFormatado =
        number_format(
            $valorFinal,
            2,
            ',',
            '.'
        );

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Resultado - Madeira & Cia
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>

<body>


    <!-- =========================
         CABEÇALHO
    ========================== -->

    <header>

        <h1>
            🌳 Madeira & Cia 🌳
        </h1>

        <p>
            🎉 Promoção de Aniversário 🎉
        </p>

        <span class="slogan">
            Damos um pau na concorrência!
        </span>

    </header>


    <!-- =========================
         RESULTADO
    ========================== -->

    <main class="container">

        <section class="card resultado">


            <div class="logo">
                🏷️
            </div>


            <h1>
                Compra calculada!
            </h1>


            <p class="saudacao">

                Olá,

                <strong>

                    <?php

                    echo htmlspecialchars($nome);

                    ?>

                </strong>!

            </p>


            <div class="informacoes">


                <!-- VALOR DA COMPRA -->

                <div class="info">

                    <span>
                        Valor da compra
                    </span>

                    <strong>

                        R$

                        <?php

                        echo $valorCompraFormatado;

                        ?>

                    </strong>

                </div>


                <!-- FORMA DE PAGAMENTO -->

                <div class="info">

                    <span>
                        Forma de pagamento
                    </span>

                    <strong>

                        <?php

                        echo $nomePagamento;

                        ?>

                    </strong>

                </div>


                <!-- DESCONTO -->

                <div class="info desconto">

                    <span>
                        Desconto
                    </span>

                    <strong>

                        <?php

                        echo $percentualDesconto;

                        ?>%

                        -

                        R$

                        <?php

                        echo $descontoFormatado;

                        ?>

                    </strong>

                </div>


                <!-- VALOR FINAL -->

                <div class="valor-final">

                    <span>
                        Valor final
                    </span>

                    <strong>

                        R$

                        <?php

                        echo $valorFinalFormatado;

                        ?>

                    </strong>

                </div>


            </div>


            <!-- =========================
                 BOTÃO VOLTAR
            ========================== -->

            <a
                href="index.html"
                class="botao-voltar"
            >
                ← Voltar
            </a>


        </section>

    </main>


    <!-- =========================
         FOOTER PICA-PAU
    ========================== -->

    <footer class="footer-picapau">

        <p>
            🪵 Obrigado por comprar na Madeira & Cia! 🪵
        </p>


        <a
            href="https://www.youtube.com/watch?v=oqUtGvg40CM"
            target="_blank"
            title="Clique aqui 👀"
        >

            <img
                src="picapau.jpg"
                alt="Pica-Pau"
            >

        </a>

    </footer>

</body>

</html>

<?php

} else {

    echo "Acesso inválido.";

}

?>