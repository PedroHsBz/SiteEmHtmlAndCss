<?php
/* ============================================================
    form.php
    Camada: VISÃO -> Orçamento
    Espera do CONTROLE: $produtos (array de Produto) e $fornecedores (array de Fornecedor)
   ============================================================ */

// Produto já escolhido: vem do POST (erro no envio) ou do link da tela de estoque
$produtoEscolhido = "";
if (isset($_POST["produto_id"])) {
    $produtoEscolhido = $_POST["produto_id"];
} elseif (isset($_GET["produto"])) {
    $produtoEscolhido = $_GET["produto"];
}
?>
<main class="conteudo container">
    <form class="formulario" method="post" action="orcamento.php?fun=cadastrar">
        <h2>Registrar orçamento de reposição</h2>
        <?php require __DIR__ . "/../layout/mensagem.php"; ?>

        <label>Fornecedor</label>
        <select name="fornecedor_id" required>
            <option value="">Escolha...</option>
            <?php foreach ($fornecedores as $f): ?>
                <option value="<?php echo $f->getId(); ?>" <?php if (valorCampo("fornecedor_id") == $f->getId()) echo "selected"; ?>>
                    <?php echo texto($f->getNome()); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p>Não está na lista? <a href="fornecedor.php?fun=salvar">Cadastre o fornecedor</a> e volte aqui.</p>

        <label>Produto</label>
        <select name="produto_id" required>
            <option value="">Escolha...</option>
            <?php foreach ($produtos as $p): ?>
                <option value="<?php echo $p->getId(); ?>" <?php if ($produtoEscolhido == $p->getId()) echo "selected"; ?>>
                    <?php echo texto($p->getNome()); ?> (estoque: <?php echo $p->getEstoque(); ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Quantidade</label>
        <input type="number" name="quantidade" min="1" value="<?php if (valorCampo("quantidade") == "") { echo 1; } else { echo valorCampo("quantidade"); } ?>" required>

        <label>Valor unitário (R$)</label>
        <input type="number" name="valor_unitario" step="0.01" min="0" value="<?php echo valorCampo("valor_unitario"); ?>" required>

        <label>Vencimento do pagamento (deixe vazio se o fornecedor recebe na entrega)</label>
        <input type="date" name="vencimento" value="<?php echo valorCampo("vencimento"); ?>">

        <button class="botao" type="submit" name="enviar">Registrar</button>
        <a class="linkVoltar" href="orcamento.php?fun=listar">Voltar</a>
    </form>
</main>
