<?php
/* ==========================================================================
 *  CadastrarConta.php
 *  Camada: CONTROLE
 *
 *  O financeiro cadastra uma conta avulsa (aluguel, energia, serviço...).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/conta/ContaDAO.php";

class CadastrarConta {

    public function __construct() {

        if (!exigirAcesso(array("financeiro", "gerente"))) return;

        if (!enviado()) {
            require __DIR__ . "/../../visao/conta/form.php";
            return;
        }

        $c = new Conta();
        $c->setTipo(campo("tipo"));
        $c->setDescricao(campo("descricao"));
        $c->setValor(campo("valor"));
        // vazio = sem vencimento
        if (campo("vencimento") == "") {
            $c->setVencimento(null);
        } else {
            $c->setVencimento(campo("vencimento"));
        }

        if (trim($c->getDescricao()) == "") {
            $erro = "Informe a descrição.";
        } elseif ($c->getValor() <= 0) {
            $erro = "Informe um valor maior que zero.";
        }

        if (isset($erro)) {
            require __DIR__ . "/../../visao/conta/form.php";
            return;
        }

        $dao = new ContaDAO();
        $dao->cadastrar($c);

        $status = "Conta cadastrada.";
        $tipo   = "";
        $filtro = "";
        $lista  = $dao->listar("", "");
        require __DIR__ . "/../../visao/conta/lista.php";
    }
}
