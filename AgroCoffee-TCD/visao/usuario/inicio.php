<?php
/* ============================================================
    inicio.php
    Camada: VISÃO -> Usuário
    Página inicial depois do login, com os atalhos do perfil
    agrupados por área (Vendas, Estoque, Financeiro, Administração).
   ============================================================ */

$usuario = usuarioLogado();

// Ícones simples em SVG (traço), um por tipo de atalho
$icones = array(
    "pedidos"      => '<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="M9 11h6M9 15h4"/>',
    "novo"         => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
    "orcamento"    => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6M10 17h6"/>',
    "clientes"     => '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2c2.8.4 5 2.8 5 5.8"/>',
    "produtos"     => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
    "historico"    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
    "fornecedores" => '<path d="M2 6h11v10H2z"/><path d="M13 9h4l4 4v3h-8"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
    "contas"       => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/>',
    "cadastrarConta" => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M12 8v8M8 12h8"/>',
    "relatorio"    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    "usuarios"     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/>',
    "catalogo"     => '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
    "meusPedidos"  => '<path d="M8 6h13M8 12h13M8 18h13"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/>',
);

// Atalhos por área: [link, título, descrição, ícone]
$grupos = array();

if ($usuario->getPerfil() == "cliente") {
    $grupos["Minhas compras"] = array(
        array("produto.php?fun=listar", "Ver catálogo e fazer pedido", "Tratores e implementos disponíveis", "catalogo"),
        array("pedido.php?fun=meus", "Meus pedidos", "Acompanhe ou cancele seus pedidos", "meusPedidos"),
    );
}
if (temAcesso(array("vendedor", "gerente"))) {
    $grupos["Vendas"] = array(
        array("pedido.php?fun=listar&status=Pendente", "Pedidos pendentes", "Contate o cliente e conclua a venda", "pedidos"),
        array("pedido.php?fun=novo", "Registrar pedido", "Para quem chegou pelo WhatsApp ou balcão", "novo"),
        array("cliente.php?fun=listar", "Clientes", "Cadastro e histórico de compras", "clientes"),
    );
}
if (temAcesso(array("vendedor", "financeiro", "gerente"))) {
    $estoque = array(
        array("produto.php?fun=gerenciar", "Produtos e estoque", "Cadastro, entradas e saídas", "produtos"),
        array("produto.php?fun=historico", "Histórico de estoque", "Todas as movimentações", "historico"),
        array("orcamento.php?fun=listar", "Orçamentos", "Reposição com os fornecedores", "orcamento"),
        array("fornecedor.php?fun=listar", "Fornecedores", "Quem fornece os produtos", "fornecedores"),
    );
    if (temAcesso(array("vendedor", "gerente"))) {
        array_unshift($estoque, array("orcamento.php?fun=cadastrar", "Registrar orçamento", "Pedir reposição de um produto", "novo"));
    }
    $grupos["Estoque e reposição"] = $estoque;
}
if (temAcesso(array("financeiro", "gerente"))) {
    $grupos["Financeiro"] = array(
        array("conta.php?fun=listar&status=Aberta", "Contas em aberto", "A pagar e a receber, com juros", "contas"),
        array("conta.php?fun=cadastrar", "Cadastrar conta", "Despesas avulsas", "cadastrarConta"),
        array("conta.php?fun=relatorio", "Relatório financeiro", "Resumo do período, para imprimir", "relatorio"),
    );
}
if (temAcesso(array("gerente"))) {
    $grupos["Administração"] = array(
        array("usuario.php?fun=listar", "Usuários", "Funcionários e permissões", "usuarios"),
    );
}

$nomesPerfil = array("cliente" => "Cliente", "vendedor" => "Vendedor", "financeiro" => "Financeiro", "gerente" => "Gerente");
?>
<main class="conteudo container">
    <div class="boasVindas">
        <p class="perfilEtiqueta"><?php echo $nomesPerfil[$usuario->getPerfil()]; ?></p>
        <h2>Bem-vindo(a), <?php echo texto($usuario->getNome()); ?>!</h2>
        <p>O que você quer fazer hoje?</p>
    </div>

    <?php foreach ($grupos as $nomeGrupo => $atalhos): ?>
        <div class="grupoAtalhos">
            <h3><?php echo $nomeGrupo; ?></h3>
            <div class="atalhos">
                <?php foreach ($atalhos as $a): ?>
                    <a class="atalho" href="<?php echo $a[0]; ?>">
                        <span class="iconeAtalho" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $icones[$a[3]]; ?></svg>
                        </span>
                        <span class="textoAtalho">
                            <strong><?php echo $a[1]; ?></strong>
                            <small><?php echo $a[2]; ?></small>
                        </span>
                        <span class="setaAtalho" aria-hidden="true">&rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</main>