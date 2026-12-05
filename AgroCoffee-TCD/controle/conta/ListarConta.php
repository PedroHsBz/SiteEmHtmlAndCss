<?php
/* ==========================================================================
 *  ListarConta.php
 *  Camada: CONTROLE
 *
 *  Contas a pagar e a receber (financeiro e gerente), com filtros:
 *    conta.php?fun=listar&tipo=Pagar&status=Aberta
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/conta/ContaDAO.php";

class ListarConta {

    public function __construct() {

        if (!exigirAcesso(array("financeiro", "gerente"))) return;

        $tipo   = parametro("tipo");
        $filtro = parametro("status");

        $dao   = new ContaDAO();
        $busca = parametro("busca");
        $campo = parametro("campo");   // "Buscar em" (vazio = todos os campos)
        $lista = $dao->listar($tipo, $filtro, $busca, $campo);
        require __DIR__ . "/../../visao/conta/lista.php";
    }
}
