<?php
/* ==========================================================================
 *  Requisicao.php
 *  Camada: CONTROLE
 *
 *  Funções para ler o que veio da tela (URL e formulário) sempre do mesmo
 *  jeito, sem avisos do PHP quando um campo não veio.
 *  Carregado junto com o Acesso.php, então todo controlador pode usar.
 * ========================================================================== */

// id que veio na URL (?id=3) como número; 0 se não veio.
function idDaUrl() {
    if (isset($_GET["id"])) {
        return (int) $_GET["id"];
    }
    return 0;
}

// Valor de um campo do formulário (POST) sem espaços nas pontas; "" se não veio.
// Uma lista (nome[]=...) também vira "": só um formulário forjado manda isso.
function campo($nome) {
    if (isset($_POST[$nome]) && is_string($_POST[$nome])) {
        return trim($_POST[$nome]);
    }
    return "";
}

// Para as telas: o mesmo campo() já protegido com htmlspecialchars, para
// repreencher o formulário quando o envio volta com erro.
// Exemplo na tela: value="..." com echo valorCampo("valor")
function valorCampo($nome) {
    return htmlspecialchars(campo($nome));
}

// Valor de um parâmetro da URL (GET), como busca e filtros; "" se não veio.
function parametro($nome) {
    if (isset($_GET[$nome]) && is_string($_GET[$nome])) {
        return trim($_GET[$nome]);
    }
    return "";
}

// true se o formulário foi enviado pelo botão com este name.
function enviado($botao = "enviar") {
    return isset($_POST[$botao]);
}

// Mostra a mensagem padrão quando o registro pedido não existe.
// Exemplo: naoEncontrado("Pedido")  ->  "Pedido não encontrado."
function naoEncontrado($oQue) {
    echo "<main class='conteudo container'><p class='erro'>" . htmlspecialchars($oQue) . " não encontrado.</p></main>";
}
