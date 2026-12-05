<?php
/* ==========================================================================
 *  ListarFornecedor.php
 *  Camada: CONTROLE
 *
 *  Lista de fornecedores (vendedor, financeiro e gerente), com busca.
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/fornecedor/FornecedorDAO.php";

class ListarFornecedor {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao   = new FornecedorDAO();
        $busca = parametro("busca");
        $campo = parametro("campo");   // "Buscar em" (vazio = todos os campos)
        $lista = $dao->listar(false, $busca, $campo);
        require __DIR__ . "/../../visao/fornecedor/lista.php";
    }
}
