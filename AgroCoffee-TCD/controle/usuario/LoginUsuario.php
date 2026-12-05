<?php
/* ==========================================================================
 *  LoginUsuario.php
 *  Camada: CONTROLE
 *
 *    - O roteador cria o objeto ANTES do topo.php: se o e-mail e a senha
 *      conferirem, guarda o usuário na sessão e o header() leva para a
 *      página inicial (precisa ser antes de qualquer HTML).
 *    - Senão, depois do topo, mostrar() exibe o form (com o erro, se houver).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/usuario/UsuarioDAO.php";

class LoginUsuario {

    private $erro = null;

    public function __construct() {

        if (!enviado()) {
            return;
        }

        $dao     = new UsuarioDAO();
        $usuario = $dao->logar(campo("email"), $_POST["senha"]);

        if ($usuario === null) {
            $this->erro = "E-mail ou senha incorretos.";
            return;
        }

        $_SESSION["usuario"] = serialize($usuario);
        header("Location: usuario.php?fun=inicio");
        exit;
    }

    public function mostrar() {
        $erro = $this->erro;
        require __DIR__ . "/../../visao/usuario/formLogin.php";
    }
}
