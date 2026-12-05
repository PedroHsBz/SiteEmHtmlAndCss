<?php
/* ==========================================================================
 *  pagina.php
 *  ROTEADOR das páginas institucionais.
 *
 *      pagina.php?fun=sobre     -> Sobre Nós
 *      pagina.php?fun=servicos  -> Serviços
 *      pagina.php?fun=creditos  -> Créditos das imagens
 * ========================================================================== */

session_start();
require_once __DIR__ . "/controle/Acesso.php";

$fun = "";
if (isset($_GET["fun"])) {
    $fun = $_GET["fun"];
}

// Título da aba do navegador (WCAG 2.4.2)
$titulos = array(
    "sobre" => "Sobre nós",
    "servicos" => "Serviços",
    "creditos" => "Créditos das imagens",
);
$tituloPagina = "Página inicial";
if (isset($titulos[$fun])) {
    $tituloPagina = $titulos[$fun];
}

require_once __DIR__ . "/visao/layout/topo.php";


switch ($fun) {
    case "sobre":
        require_once __DIR__ . "/visao/pagina/sobre.php";
        break;

    case "servicos":
        require_once __DIR__ . "/visao/pagina/servicos.php";
        break;

    case "creditos":
        require_once __DIR__ . "/visao/pagina/creditos.php";
        break;

    default:
        require_once __DIR__ . "/visao/pagina/home.php";
        break;
}

require_once __DIR__ . "/visao/layout/base.php";
