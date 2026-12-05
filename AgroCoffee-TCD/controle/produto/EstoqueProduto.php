<?php
/* ==========================================================================
 *  EstoqueProduto.php
 *  Camada: CONTROLE
 *
 *  Mostra o estoque de um produto e suas movimentações, e permite dar
 *  entrada ou saída manual (ex.: correção de inventário).
 *    produto.php?fun=estoque&id=3
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/produto/ProdutoDAO.php";

class EstoqueProduto {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao = new ProdutoDAO();
        $id  = idDaUrl();

        if (enviado()) {
            $quantidade = (int) campo("quantidade");

            if ($quantidade < 1) {
                $erro = "A quantidade precisa ser pelo menos 1.";
            } elseif (campo("motivo") == "") {
                $erro = "Informe o motivo.";
            } elseif (!$dao->movimentar($id, campo("tipo"), $quantidade, campo("motivo"))) {
                $erro = "Estoque insuficiente para essa saída.";
            } else {
                $status = "Estoque atualizado.";
            }
        }

        $produto = $dao->exibir($id);
        if ($produto === null) {
            naoEncontrado("Produto");
            return;
        }

        $movimentos = $dao->listarMovimentos($id);
        require __DIR__ . "/../../visao/produto/estoque.php";
    }
}
