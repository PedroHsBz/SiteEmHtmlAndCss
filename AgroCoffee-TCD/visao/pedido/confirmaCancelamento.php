<?php
/* ============================================================
    confirmaCancelamento.php
    Camada: VISÃO -> Pedido
    Pergunta ao cliente se ele quer mesmo cancelar.
    Espera do CONTROLE: $pedido (Pedido)
   ============================================================ */
?>
<main class="conteudo container">
    <h2>Cancelar pedido #<?php echo $pedido->getId(); ?></h2>
    <p>
        Tem certeza que deseja cancelar o pedido de
        <strong><?php echo $pedido->getQuantidade(); ?>x <?php echo texto($pedido->getProdutoNome()); ?></strong>
        (<?php echo dinheiro($pedido->getValor()); ?>)?
    </p>
    <!-- Cancelar só por formulário (POST): um link não consegue cancelar nada -->
    <form method="post" action="pedido.php?fun=cancelar&id=<?php echo $pedido->getId(); ?>">
        <button class="botao botaoPerigo" type="submit" name="confirmar">Sim, cancelar</button>
        <a class="botao botaoSecundario" href="pedido.php?fun=meus">Não, voltar</a>
    </form>
</main>
