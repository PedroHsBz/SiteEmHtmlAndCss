<?php
/* ==========================================================================
 *  ExibirProduto.php
 *  Camada: CONTROLE
 *
 *  Página de um produto. Se o cliente estiver logado, a visão mostra o
 *  formulário de pedido (que envia para pedido.php?fun=cadastrar).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/produto/ProdutoDAO.php";

class ExibirProduto {

    public function __construct() {
        $dao     = new ProdutoDAO();
        $produto = $dao->exibir(idDaUrl());

        if ($produto === null || $produto->getAtivo() == 0) {
            naoEncontrado("Produto");
            return;
        }

        require __DIR__ . "/../../visao/produto/exibe.php";
    }
}
