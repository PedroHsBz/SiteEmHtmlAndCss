<?php
/* ==========================================================================
 *  usuario.php
 *  ROTEADOR de Usuário.
 *
 *      usuario.php?fun=logar     -> LoginUsuario
 *      usuario.php?fun=cadastrar -> CadastrarUsuario (cliente se cadastra)
 *      usuario.php?fun=inicio    -> página inicial do usuário logado
 *      usuario.php?fun=listar    -> ListarUsuario   (gerente)
 *      usuario.php?fun=salvar    -> SalvarUsuario   (gerente)
 *      usuario.php?fun=ativar    -> AtivarUsuario   (gerente)
 *      usuario.php?fun=sair      -> sai do sistema
 * ========================================================================== */

session_start();
require_once __DIR__ . "/controle/Acesso.php";

$fun = "";
if (isset($_GET["fun"])) {
    $fun = $_GET["fun"];
}

// O "sair" vem antes do topo para o menu já aparecer deslogado
if ($fun == "sair") {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Título da aba do navegador (WCAG 2.4.2)
$titulos = array(
    "cadastrar" => "Criar conta",
    "inicio" => "Início",
    "listar" => "Usuários",
    "salvar" => "Cadastro de usuário",
    "ativar" => "Usuários",
    "logar" => "Entrar",
);
$tituloPagina = "Entrar";
if (isset($titulos[$fun])) {
    $tituloPagina = $titulos[$fun];
}

// O login também vem antes do topo: se a senha conferir, o header() já leva ao início.
// Vale para "logar" e para qualquer outro fun que cai no default do switch.
$login = null;
if ($fun == "logar" || !isset($titulos[$fun])) {
    require_once __DIR__ . "/controle/usuario/LoginUsuario.php";
    $login = new LoginUsuario();
}

require_once __DIR__ . "/visao/layout/topo.php";

switch ($fun) {
    case "cadastrar":
        require_once __DIR__ . "/controle/usuario/CadastrarUsuario.php";
        new CadastrarUsuario();
        break;

    case "inicio":
        if (usuarioLogado() === null) {
            require_once __DIR__ . "/visao/layout/semAcesso.php";
        } else {
            require_once __DIR__ . "/visao/usuario/inicio.php";
        }
        break;

    case "listar":
        require_once __DIR__ . "/controle/usuario/ListarUsuario.php";
        new ListarUsuario();
        break;

    case "salvar":
        require_once __DIR__ . "/controle/usuario/SalvarUsuario.php";
        new SalvarUsuario();
        break;

    case "ativar":
        require_once __DIR__ . "/controle/usuario/AtivarUsuario.php";
        new AtivarUsuario();
        break;

    case "logar":
    default:
        $login->mostrar();
        break;
}

require_once __DIR__ . "/visao/layout/base.php";
