<?php
/* ==========================================================================
 *  SalvarFornecedor.php
 *  Camada: CONTROLE
 *
 *  Cadastra ou altera um fornecedor.
 *    fornecedor.php?fun=salvar        -> novo
 *    fornecedor.php?fun=salvar&id=3   -> alterar o fornecedor 3
 *  Fornecedor inativo não aparece na hora de registrar orçamento.
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/fornecedor/FornecedorDAO.php";

class SalvarFornecedor {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao = new FornecedorDAO();

        if (!enviado()) {
            if (idDaUrl()) {
                $f = $dao->exibir(idDaUrl());
                if ($f === null) {
                    naoEncontrado("Fornecedor");
                    return;
                }
            } else {
                $f = new Fornecedor();
            }
            require __DIR__ . "/../../visao/fornecedor/form.php";
            return;
        }

        $f = new Fornecedor();
        $f->setId(campo("id"));
        $f->setNome(campo("nome"));
        $f->setCnpj(campo("cnpj"));
        $f->setTelefone(campo("telefone"));
        $f->setEmail(campo("email"));
        if (isset($_POST["ativo"])) {
            $f->setAtivo(1);
        } else {
            $f->setAtivo(0);
        }

        if ($f->getNome() == "" || $f->getTelefone() == "") {
            $erro = "Informe o nome e o telefone.";
        } elseif ($dao->cnpjEmUso($f->getCnpj(), (int) $f->getId())) {
            $erro = "Já existe um fornecedor com este CNPJ.";
        }

        if (isset($erro)) {
            require __DIR__ . "/../../visao/fornecedor/form.php";
            return;
        }

        if ($f->getId() == "") {
            $dao->cadastrar($f);
            $status = "Fornecedor " . $f->getNome() . " cadastrado.";
        } else {
            $dao->alterar($f);
            $status = "Fornecedor " . $f->getNome() . " alterado.";
        }

        $busca = "";
        $lista = $dao->listar(false);
        require __DIR__ . "/../../visao/fornecedor/lista.php";
    }
}
