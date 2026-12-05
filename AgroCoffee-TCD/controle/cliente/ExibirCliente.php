<?php
/* ==========================================================================
 *  ExibirCliente.php
 *  Camada: CONTROLE
 *
 *  Ficha do cliente com o histórico de pedidos dele (site e balcão).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/cliente/ClienteDAO.php";
require_once __DIR__ . "/../../modelo/pedido/PedidoDAO.php";

class ExibirCliente {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "gerente"))) return;

        $dao     = new ClienteDAO();
        $cliente = $dao->exibir(idDaUrl());

        if ($cliente === null) {
            naoEncontrado("Cliente");
            return;
        }

        $pedidoDAO = new PedidoDAO();
        $pedidos   = $pedidoDAO->listarDoCliente($cliente->getId());
        require __DIR__ . "/../../visao/cliente/exibe.php";
    }
}
