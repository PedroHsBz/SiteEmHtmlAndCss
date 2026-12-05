<?php
/* ==========================================================================
 *  ListarCliente.php
 *  Camada: CONTROLE
 *
 *  Lista de clientes (vendedor e gerente), com busca:
 *    cliente.php?fun=listar&busca=jose
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/cliente/ClienteDAO.php";

class ListarCliente {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "gerente"))) return;

        $dao   = new ClienteDAO();
        $busca = parametro("busca");
        $campo = parametro("campo");   // "Buscar em" (vazio = todos os campos)
        $lista = $dao->listar($busca, $campo);
        require __DIR__ . "/../../visao/cliente/lista.php";
    }
}
