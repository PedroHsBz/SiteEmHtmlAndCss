<?php
/* ============================================================
    confirmaExclusao.php
    Camada: VISÃO -> Cliente
    Espera do CONTROLE: $cliente (Cliente)
   ============================================================ */
?>
<main class="conteudo container">
    <h2>Excluir cliente</h2>
    <p>Tem certeza que deseja excluir <strong><?php echo texto($cliente->getNome()); ?></strong>?</p>
    <!-- Excluir só por formulário (POST): um link não consegue apagar nada -->
    <form method="post" action="cliente.php?fun=excluir&id=<?php echo $cliente->getId(); ?>">
        <button class="botao botaoPerigo" type="submit" name="confirmar">Sim, excluir</button>
        <a class="botao botaoSecundario" href="cliente.php?fun=listar">Não, voltar</a>
    </form>
</main>
