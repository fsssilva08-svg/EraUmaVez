<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>stem</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">

        <a href="home" title="home"  class="header-logo">
            <img src="imagens/logo.png" alt="stem">
        </a>

        <a href="javascript:showMenu()" title="mostrar menu" class="header-menu">
            <img src="imagens/menu.webp" alt="menu"> 
        </a>

        <nav class="header-nav">
            <ul>
                <li><a href="home" title="home" >home</a></li>
                <li><a href="quem-somos" title="Quem somos" >Quem Somos</a></li>
                <li><a href="lancamentos" title="lançamentos" >lancamentos</a></li>
                <li><a href="contatos" title="contatos">contatos</a></li>

            </ul>
        </nav>  
    </header>

        <main>
            <?php
            /*para checar se tem alguma na url se usa um laço de repitição*/
                if(isset($_GET["param"])){
                $param = $_GET["param"];
                $p = explode("/", $param);
                }
                  //print_r($p);
            //print_r($_GET);
            /*Esse trecho de código PHP está pegando o que foi enviado pela URL usando o método GET, separando a string com explode() e provavelmente usando isso depois para carregar dados de um produto, página ou rota específica.*/
            //Separar o parametro por / sse código é um roteador básico em PHP que, com base em parâmetros passados pela URL (param), decide qual arquivo incluir. Ele separa a string por / e monta dinamicamente o caminho.
            $page = $p[0] ?? "home";
            $jogo = $p[1] ?? NULL;

            if ($page == "jogo") {
                $pagina = "jogo/{$jogo}.php";
            } else {
                $pagina = "paginas/{$page}.php";
            } 

            //verificar se existe a pagina -- file_exists vai verificar
            if (file_exists($pagina)){
                include $pagina; //Caso ela exista o include abre a pagina 
            } else {
                include "paginas/erro.php"; //Se não abre a pagina de erro
            }
            ?>
    </main>
    <footer class="footer">
        <p> desenvolvido por Felipee </p>
    </footer>

    <script>
        function showMenu(){
            var menu = document.querySelector(".header-nav");
            menu.classList.toggle("show");
        }
    </script>
</body>
</html>
