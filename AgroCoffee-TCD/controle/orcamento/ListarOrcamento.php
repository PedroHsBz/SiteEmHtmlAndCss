<?php
/* ==========================================================================
 *  ListarOrcamento.php
 *  Camada: CONTROLE
 *
 *  Lista de orçamentos de reposição (vendedor, financeiro e gerente).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/orcamento/OrcamentoDAO.php";

class ListarOrcamento {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao   = new OrcamentoDAO();
        $busca = parametro("busca");
        $campo = parametro("campo");   // "Buscar em" (vazio = todos os campos)
        $lista = $dao->listar($busca, $campo);
        require __DIR__ . "/../../visao/orcamento/lista.php";
    }
}
