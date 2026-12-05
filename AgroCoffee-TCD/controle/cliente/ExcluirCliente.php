<?php
/* ==========================================================================
 *  ExcluirCliente.php
 *  Camada: CONTROLE
 *
 *  Exclusão em 2 passos, igual à agenda:
 *    1. cliente.php?fun=excluir&id=3           -> pede confirmação
 *    2. cliente.php?fun=excluir&id=3  (POST, botão "confirmar") -> exclui e volta para a lista
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/cliente/ClienteDAO.php";

class ExcluirCliente {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "gerente"))) return;

        $dao     = new ClienteDAO();
        $cliente = $dao->exibir(idDaUrl());
        $busca   = "";

        if ($cliente === null) {
            $erro  = "Cliente não encontrado.";
            $lista = $dao->listar();
            require __DIR__ . "/../../visao/cliente/lista.php";
            return;
        }

        // Passo 2 — confirmado: exclui e mostra a lista
        if (enviado("confirmar")) {
            $erro = $dao->excluir($cliente);
            if ($erro === null) {
                $status = "Cliente " . $cliente->getNome() . " excluído.";
            }
            $lista = $dao->listar();
            require __DIR__ . "/../../visao/cliente/lista.php";
            return;
        }

        // Passo 1 — pede confirmação
        require __DIR__ . "/../../visao/cliente/confirmaExclusao.php";
    }
}
