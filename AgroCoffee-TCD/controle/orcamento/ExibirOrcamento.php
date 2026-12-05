<?php
/* ==========================================================================
 *  ExibirOrcamento.php
 *  Camada: CONTROLE
 *
 *  Detalhe do orçamento. Só o GERENTE pode:
 *    - Aprovar: gera a conta a pagar (OrcamentoDAO::aprovar)
 *    - Rejeitar: precisa informar o motivo
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/orcamento/OrcamentoDAO.php";

class ExibirOrcamento {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao       = new OrcamentoDAO();
        $id        = idDaUrl();
        $orcamento = $dao->exibir($id);
        $gerente   = temAcesso(array("gerente"));

        if ($orcamento === null) {
            naoEncontrado("Orçamento");
            return;
        }

        if ($gerente && enviado("aprovar")) {
            $erro = $dao->aprovar($orcamento);
            if ($erro === null) {
                $status = "Orçamento aprovado. A conta a pagar foi enviada ao financeiro.";
            }
        }

        if ($gerente && enviado("rejeitar")) {
            if (campo("motivo") == "") {
                $erro = "Informe o motivo da rejeição.";
            } elseif ($dao->rejeitar($id, campo("motivo"))) {
                $status = "Orçamento rejeitado.";
            } else {
                $erro = "Só é possível rejeitar orçamentos pendentes.";
            }
        }

        $orcamento = $dao->exibir($id);
        require __DIR__ . "/../../visao/orcamento/detalhe.php";
    }
}
