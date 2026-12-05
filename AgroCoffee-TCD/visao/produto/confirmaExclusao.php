<?php
/* ============================================================
    confirmaExclusao.php
    Camada: VISÃO -> Produto
    Espera do CONTROLE: $produto (Produto)
   ============================================================ */
?>
<main class="conteudo container">
    <h2>Excluir produto</h2>
    <p>Tem certeza que deseja excluir <strong><?php echo texto($produto->getNome()); ?></strong>?</p>
    <p>O histórico de estoque deste produto também será apagado.</p>
    <!-- Excluir só por formulário (POST): um link não consegue apagar nada -->
    <form method="post" action="produto.php?fun=excluir&id=<?php echo $produto->getId(); ?>">
        <button class="botao botaoPerigo" type="submit" name="confirmar">Sim, excluir</button>
        <a class="botao botaoSecundario" href="produto.php?fun=gerenciar">Não, voltar</a>
    </form>
</main>
