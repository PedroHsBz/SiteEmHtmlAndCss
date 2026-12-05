<?php
/* ==========================================================================
 *  SalvarProduto.php
 *  Camada: CONTROLE
 *
 *  Cadastra um produto novo ou altera um existente.
 *    produto.php?fun=salvar        -> novo
 *    produto.php?fun=salvar&id=3   -> alterar o produto 3
 *  A foto é enviada por upload (igual ao cadastro de contato da agenda).
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/produto/ProdutoDAO.php";

class SalvarProduto {

    public function __construct() {

        if (!exigirAcesso(array("vendedor", "financeiro", "gerente"))) return;

        $dao = new ProdutoDAO();

        if (!enviado()) {
            if (idDaUrl()) {
                $p = $dao->exibir(idDaUrl());
                if ($p === null) {
                    naoEncontrado("Produto");
                    return;
                }
            } else {
                $p = new Produto();
            }
            require __DIR__ . "/../../visao/produto/form.php";
            return;
        }

        $p = new Produto();
        $p->setId(campo("id"));
        $p->setCategoria(campo("categoria"));
        $p->setMarca(campo("marca"));
        $p->setModelo(campo("modelo"));
        $p->setCondicao(campo("condicao"));
        $p->setAno(campo("ano"));
        $p->setHoras(campo("horas"));
        $p->setPreco(campo("preco"));
        $p->setDescricao(campo("descricao"));
        if (isset($_POST["ativo"])) {
            $p->setAtivo(1);
        } else {
            $p->setAtivo(0);
        }
        $p->setImagem(campo("imagemAtual"));   // mantém a foto antiga se não enviar outra

        /* ----------- Upload da foto ----------- */
        if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));

            if (in_array($extensao, array("jpg", "jpeg", "png", "webp"))) {
                $novoNome = uniqid("produto-") . "." . $extensao;
                $pasta    = __DIR__ . "/../../assets/img/produtos/";

                // A pasta das fotos não vai para o GitHub (.gitignore):
                // numa instalação nova ela é criada no primeiro upload.
                if (!is_dir($pasta)) {
                    mkdir($pasta, 0755, true);
                }

                if (is_dir($pasta) && move_uploaded_file($_FILES["imagem"]["tmp_name"], $pasta . $novoNome)) {
                    $p->setImagem("assets/img/produtos/" . $novoNome);
                } else {
                    error_log("AgroCoffee - não foi possível gravar a foto em " . $pasta);
                    $erroFoto = "Não foi possível salvar a foto. Tente novamente ou fale com o administrador.";
                }
            } else {
                $erroFoto = "A foto precisa ser JPG, PNG ou WEBP.";
            }
        }

        if (isset($erroFoto)) {
            $erro = $erroFoto;
        } elseif (trim($p->getMarca()) == "" || trim($p->getModelo()) == "") {
            $erro = "Informe a marca e o modelo.";
        } elseif ($p->getPreco() <= 0) {
            $erro = "Informe um preço maior que zero.";
        } elseif ($p->getImagem() == "") {
            $erro = "Envie uma foto do produto.";
        }

        if (isset($erro)) {
            require __DIR__ . "/../../visao/produto/form.php";
            return;
        }

        if ($p->getId() == "") {
            $dao->cadastrar($p);
            $status = "Produto " . $p->getNome() . " cadastrado. Lembre de dar entrada no estoque.";
        } else {
            $dao->alterar($p);
            $status = "Produto " . $p->getNome() . " alterado.";
        }

        $lista = $dao->listar(false);
        require __DIR__ . "/../../visao/produto/admin.php";
    }
}
