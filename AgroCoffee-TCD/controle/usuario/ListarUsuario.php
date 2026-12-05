<?php
/* ==========================================================================
 *  ListarUsuario.php
 *  Camada: CONTROLE
 *
 *  Lista de usuários (somente gerente).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/usuario/UsuarioDAO.php";

class ListarUsuario {

    public function __construct() {

        if (!exigirAcesso(array("gerente"))) return;

        $dao   = new UsuarioDAO();
        $lista = $dao->listar();
        require __DIR__ . "/../../visao/usuario/lista.php";
    }
}
