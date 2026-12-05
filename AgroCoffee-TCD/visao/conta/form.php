<?php
/* ============================================================
    form.php
    Camada: VISÃO -> Conta
    Cadastro de conta avulsa.
   ============================================================ */

?>
<main class="conteudo container">
    <form class="formulario" method="post" action="conta.php?fun=cadastrar">
        <h2>Cadastrar conta</h2>
        <?php require __DIR__ . "/../layout/mensagem.php"; ?>

        <label>Tipo</label>
        <select name="tipo">
            <option value="Pagar">A pagar</option>
            <option value="Receber" <?php if (valorCampo("tipo") == "Receber") echo "selected"; ?>>A receber</option>
        </select>

        <label>Descrição</label>
        <input type="text" name="descricao" value="<?php echo valorCampo("descricao"); ?>" placeholder="Ex.: Aluguel do galpão" required>

        <label>Valor (R$)</label>
        <input type="number" name="valor" step="0.01" min="0" value="<?php echo valorCampo("valor"); ?>" required>

        <label>Vencimento (deixe vazio se for pagar na entrega)</label>
        <input type="date" name="vencimento" value="<?php echo valorCampo("vencimento"); ?>">

        <button class="botao" type="submit" name="enviar">Cadastrar</button>
        <a class="linkVoltar" href="conta.php?fun=listar">Voltar</a>
    </form>
</main>
