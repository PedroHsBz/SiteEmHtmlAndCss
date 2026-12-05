<?php
/* ============================================================
    lista.php
    Camada: VISÃO -> Conta
    Espera do CONTROLE: $lista (array de Conta), $tipo e $filtro
   ============================================================ */

// Soma do que está em aberto, para mostrar no topo
$aPagar   = 0;
$aReceber = 0;
foreach ($lista as $c) {
    if ($c->getStatus() == "Aberta" && $c->getTipo() == "Pagar") {
        $aPagar += $c->getValor();
    }
    if ($c->getStatus() == "Aberta" && $c->getTipo() == "Receber") {
        $aReceber += $c->getValor();
    }
}
$hoje = date("Y-m-d");
?>
<main class="conteudo">
    <!-- Título à esquerda; ações à direita -->
    <div class="cabecalhoRelatorio">
        <div>
            <h2>Contas a pagar e a receber</h2>
            <p class="periodoInfo">
                Contas a receber vencidas têm juros de <?php echo Conta::JUROS_AO_MES; ?>% ao mês de atraso
                (cada mês começado conta inteiro).
            </p>
        </div>
        <div class="acoesRelatorio">
            <a class="botao" href="conta.php?fun=cadastrar">+ Cadastrar conta</a>
            <a class="botaoContorno" href="conta.php?fun=relatorio">Relatório</a>
        </div>
    </div>
    <?php require __DIR__ . "/../layout/mensagem.php"; ?>

    <!-- Totais em aberto da lista filtrada -->
    <div class="resumo resumoContas">
        <div class="caixaResumo caixaPagar">
            <span>A pagar em aberto</span>
            <strong><?php echo dinheiro($aPagar); ?></strong>
        </div>
        <div class="caixaResumo caixaReceber">
            <span>A receber em aberto</span>
            <strong><?php echo dinheiro($aReceber); ?></strong>
        </div>
    </div>

    <form class="filtros" method="get" action="conta.php">
        <input type="hidden" name="fun" value="listar">
        <?php $camposBusca = ContaDAO::camposBusca(); require __DIR__ . "/../layout/campoBusca.php"; ?>
        <input type="text" name="busca" value="<?php if (isset($busca)) { echo texto($busca); } ?>" placeholder="Digite o que procura">
        <select name="tipo" aria-label="Tipo de conta">
            <option value="">Pagar e receber</option>
            <option value="Pagar" <?php if ($tipo == "Pagar") echo "selected"; ?>>A pagar</option>
            <option value="Receber" <?php if ($tipo == "Receber") echo "selected"; ?>>A receber</option>
        </select>
        <select name="status" aria-label="Situação">
            <option value="">Todas</option>
            <option value="Aberta" <?php if ($filtro == "Aberta") echo "selected"; ?>>Não pago / não recebido</option>
            <option value="Paga" <?php if ($filtro == "Paga") echo "selected"; ?>>Pago / recebido</option>
        </select>
        <button class="botao" type="submit">Filtrar</button>
    </form>

    <?php if (count($lista) == 0): ?>
        <p>Nenhuma conta encontrada.</p>
    <?php else: ?>
    <table class="tabela tabelaContas">
        <tr>
            <th>Conta</th>
            <th>Valor</th>
            <th>Vencimento</th>
            <th>Situação</th>
            <th>Registrar</th>
        </tr>
        <?php foreach ($lista as $c): ?>
            <?php
            // Aberta: juros até hoje (vai subindo). Paga: juros que foram cobrados.
            if ($c->getStatus() == "Aberta") {
                $juros = $c->calcularJuros($hoje);
            } else {
                $juros = $c->getJuros();
            }
            $vencida = $c->getStatus() == "Aberta" && $c->getVencimento() != null && $c->getVencimento() < $hoje;
            ?>
            <tr>
                <!-- Tipo, descrição e parcela juntos -->
                <td>
                    <span class="tipoConta <?php if ($c->getTipo() == "Pagar") { echo "tipoPagar"; } else { echo "tipoReceber"; } ?>">
                        <?php if ($c->getTipo() == "Pagar") { echo "A pagar"; } else { echo "A receber"; } ?>
                    </span>
                    <span class="descricaoConta"><?php echo texto($c->getDescricao()); ?></span>
                    <?php if ($c->getNumeroParcela() != null): ?>
                        <small class="detalheConta">Parcela <?php echo $c->getNumeroParcela() . " de " . $c->getTotalParcelas(); ?></small>
                    <?php endif; ?>
                </td>

                <!-- Valor e, abaixo, os juros -->
                <td>
                    <span class="valorConta"><?php echo dinheiro($c->getValor()); ?></span>
                    <?php if ($juros > 0): ?>
                        <small class="detalheConta jurosConta">
                            + <?php echo dinheiro($juros); ?> de juros
                            <?php if ($c->getStatus() == "Aberta"): ?>
                                (<?php echo $c->calcularMesesAtraso($hoje); ?> mês/meses)
                            <?php endif; ?>
                        </small>
                    <?php endif; ?>
                </td>

                <td>
                    <span class="valorConta"><?php echo vencimentoBr($c->getVencimento()); ?></span>
                    <?php if ($vencida): ?>
                        <span class="status vermelho">Vencida</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if ($c->getStatus() == "Aberta"): ?>
                        <span class="status amarelo">Aberta</span>
                    <?php else: ?>
                        <span class="status verde"><?php if ($c->getTipo() == "Pagar") { echo "Paga"; } else { echo "Recebida"; } ?></span>
                        <small class="detalheConta">em <?php echo dataBr($c->getPagoEm()); ?></small>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if ($c->getStatus() == "Aberta"): ?>
                        <form class="formPagamento" method="post" action="conta.php?fun=pagar">
                            <input type="hidden" name="id" value="<?php echo $c->getId(); ?>">
                            <input type="date" name="pago_em" value="<?php echo $hoje; ?>" max="<?php echo $hoje; ?>" required
                                   aria-label="Data do <?php if ($c->getTipo() == "Pagar") { echo "pagamento"; } else { echo "recebimento"; } ?>">
                            <button class="botao" type="submit"><?php if ($c->getTipo() == "Pagar") { echo "Pagar"; } else { echo "Receber"; } ?></button>
                        </form>
                    <?php else: ?>
                        <span class="detalheConta">Concluída</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</main>
