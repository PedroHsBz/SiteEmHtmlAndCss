<?php
/* ==========================================================================
 *  AtivarUsuario.php
 *  Camada: CONTROLE
 *
 *  O gerente ativa ou desativa um usuário (usuário desativado não entra).
 *    POST em usuario.php?fun=ativar&id=3&ativo=0  -> desativa
 *    POST em usuario.php?fun=ativar&id=3&ativo=1  -> ativa
 *  Só muda com o formulário enviado (botão "confirmar"); por link não faz nada.
 * ========================================================================== */

require_once __DIR__ . "/../../modelo/usuario/UsuarioDAO.php";

class AtivarUsuario {

    public function __construct() {

        if (!exigirAcesso(array("gerente"))) return;

        $dao   = new UsuarioDAO();
        $ativo = 0;
        if (parametro("ativo") == "1") {
            $ativo = 1;
        }

        if (!enviado("confirmar")) {
            // Aberto por link (GET): não muda nada, só mostra a lista
        } elseif ($dao->exibir(idDaUrl()) === null) {
            $erro = "Usuário não encontrado.";
        } elseif (idDaUrl() == usuarioLogado()->getId()) {
            $erro = "Você não pode desativar o seu próprio usuário.";
        } else {
            $dao->alterarAtivo(idDaUrl(), $ativo);
            $status = "Usuário desativado.";
            if ($ativo == 1) {
                $status = "Usuário ativado.";
            }
        }

        $lista = $dao->listar();
        require __DIR__ . "/../../visao/usuario/lista.php";
    }
}
