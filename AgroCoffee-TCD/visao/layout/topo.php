<?php
/* ============================================================
    topo.php
    Camada: VISÃO -> Layout
    Cabeçalho e menu usados por TODAS as páginas.
    Se tiver alguém logado, aparece uma barra com os links do perfil.
   ============================================================ */

// Funções de formatação usadas nas telas

// htmlspecialchars() que aceita campo vazio (null) sem dar aviso
function texto($valor)
{
    return htmlspecialchars((string) $valor);
}

function dinheiro($valor)
{
    // &nbsp;: o "R$" nunca fica numa linha e o número na outra
    return "R$&nbsp;" . number_format($valor, 2, ",", ".");
}

function dataBr($data)
{
    return date("d/m/Y", strtotime($data));
}

// Vencimento pode ficar vazio: a conta é paga quando o produto chegar
function vencimentoBr($data)
{
    if ($data == null) {
        return "Na entrega";
    }
    return dataBr($data);
}

// Cor da etiqueta de status: verde (deu certo), vermelho (cancelado) ou amarelo (esperando)
function corStatus($status)
{
    if ($status == "Concluído" || $status == "Aprovado" || $status == "Paga") {
        return "verde";
    }
    if ($status == "Cancelado" || $status == "Rejeitado") {
        return "vermelho";
    }
    return "amarelo";
}

// Qual link do menu do usuário é a página atual (devolve a posição, ou -1).
// 1º procura o link igual (mesmo arquivo e mesma ?fun=). Se não achar, marca o
// link de lista do mesmo arquivo (ex.: detalhe do pedido -> "Pedidos") ou,
// não havendo lista, o 1º link do mesmo arquivo. Sem ?fun= vale como "listar".
function linkAtivo($links) {
    $arquivo = basename($_SERVER["SCRIPT_NAME"]);
    $fun = "listar";
    if (isset($_GET["fun"]) && $_GET["fun"] != "") {
        $fun = $_GET["fun"];
    }
    $lista   = -1;
    $primeiro = -1;

    foreach ($links as $i => $link) {
        $partes = parse_url($link[0]);
        $query = "";
        if (isset($partes["query"])) {
            $query = $partes["query"];
        }
        parse_str($query, $q);
        $funLink = "";
        if (isset($q["fun"])) {
            $funLink = $q["fun"];
        }
        if (basename($partes["path"]) != $arquivo) {
            continue;
        }
        if ($funLink == $fun) {
            return $i;
        }
        if ($lista == -1 && ($funLink == "listar" || $funLink == "gerenciar")) {
            $lista = $i;
        }
        if ($primeiro == -1) {
            $primeiro = $i;
        }
    }
    if ($lista != -1) {
        return $lista;
    }
    return $primeiro;
}

$logado = usuarioLogado();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- ?v=... muda sempre que o arquivo é salvo, então o navegador não usa a versão velha do cache -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../../assets/css/style.css"); ?>">
    <!-- jQuery: usado pelo animacoes.js (menu, animações); carrega antes dele -->
    <script src="assets/js/jquery/jquery-3.7.1.min.js"></script>
    <script src="assets/js/animacoes.js?v=<?php echo filemtime(__DIR__ . "/../../assets/js/animacoes.js"); ?>"></script>
    <!-- O roteador pode definir $tituloPagina antes de carregar o topo -->
    <title><?php if (isset($tituloPagina)) { echo texto($tituloPagina) . " – AgroCoffee"; } else { echo "AgroCoffee"; } ?></title>
</head>

<body>
    <header>
        <div class="cabecalho container">
            <div class="logo">
                <a href="index.php"><img class="imgLogo" src="assets/img/logo.png" alt="Logo AgroCoffee"></a>
            </div>
            <nav class="menu">
                <a href="index.php">Home</a>
                <a href="pagina.php?fun=sobre">Sobre Nós</a>
                <a href="pagina.php?fun=servicos">Serviços</a>
                <a href="produto.php?fun=listar">Catálogo</a>
            </nav>
            <?php if ($logado === null): ?>
                <a id="botton" href="usuario.php?fun=logar">Entrar</a>
            <?php else: ?>
            <!-- Menu do usuário no lugar do antigo botão Sair. O animacoes.js (jQuery)
                 abre e fecha (botão, clique fora ou Esc) e atualiza o aria-expanded. -->
            <div class="menuConta">
            <button class="botaoMenu" type="button" id="menuUsuario" aria-expanded="false" aria-controls="barraUsuario">
                <span aria-hidden="true">&#9776;</span> Menu
            </button>

            <?php
            // Links do perfil logado
            $linksMenu = array(array("usuario.php?fun=inicio", "Início"));
            if ($logado->getPerfil() == "cliente") {
                $linksMenu[] = array("pedido.php?fun=meus", "Meus pedidos");
            }
            if (temAcesso(array("vendedor", "gerente"))) {
                $linksMenu[] = array("pedido.php?fun=listar", "Pedidos");
                $linksMenu[] = array("cliente.php?fun=listar", "Clientes");
            }
            if (temAcesso(array("vendedor", "financeiro", "gerente"))) {
                $linksMenu[] = array("produto.php?fun=gerenciar", "Produtos");
                $linksMenu[] = array("produto.php?fun=historico", "Histórico de estoque");
                $linksMenu[] = array("orcamento.php?fun=listar", "Orçamentos");
                $linksMenu[] = array("fornecedor.php?fun=listar", "Fornecedores");
            }
            if (temAcesso(array("financeiro", "gerente"))) {
                $linksMenu[] = array("conta.php?fun=listar", "Contas");
                $linksMenu[] = array("conta.php?fun=relatorio", "Relatório");
            }
            if (temAcesso(array("gerente"))) {
                $linksMenu[] = array("usuario.php?fun=listar", "Usuários");
            }
            $ativo = linkAtivo($linksMenu);
            ?>

            <!-- Barra com destaque: a pílula (.pilula) desliza até o link sob o mouse
                 ou o foco do teclado e volta para o link da página atual (.ativo).
                 Quem move a pílula é o assets/js/animacoes.js. -->
            <nav class="barraUsuario" id="barraUsuario" aria-label="Menu do usuário">
                <span class="pilula" aria-hidden="true"></span>
                <?php foreach ($linksMenu as $i => $link): ?>
                    <?php if ($i === $ativo): ?>
                        <a class="ativo" aria-current="page" href="<?php echo $link[0]; ?>"><?php echo $link[1]; ?></a>
                    <?php else: ?>
                        <a href="<?php echo $link[0]; ?>"><?php echo $link[1]; ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <hr>
                <a class="sairMenu" href="usuario.php?fun=sair">Sair</a>
            </nav>
            </div>
            <?php endif; ?>
        </div>
    </header>