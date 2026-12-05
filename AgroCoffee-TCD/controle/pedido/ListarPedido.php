<?php
/* ==========================================================================
 *  ListarPedido.php
 *  Camada: CONTROLE
 *
 *  Todos os pedidos, para vendedor e gerente.
 *    pedido.php?fun=listar&status=Pendente  -> filtra pelo status
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/pedido/PedidoDAO.php";

class ListarPedido {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "gerente"))) return;

        $filtro = parametro("status");

        $dao   = new PedidoDAO();
        $busca = parametro("busca");
        $campo = parametro("campo");   // "Buscar em" (vazio = todos os campos)
        $lista = $dao->listar($filtro, $busca, $campo);
        require __DIR__ . "/../../visao/pedido/lista.php";
    }
}
