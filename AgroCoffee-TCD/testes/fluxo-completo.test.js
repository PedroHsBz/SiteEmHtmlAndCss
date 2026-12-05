/* ==========================================================================
 *  fluxo-completo.test.js  (teste de ponta a ponta para o seminário)
 *
 *  Percorre o caminho principal do sistema com três perfis:
 *    1. Cliente escolhe um produto em estoque no catálogo e faz o pedido.
 *    2. Vendedor abre o pedido e conclui em 2 parcelas.
 *    3. Financeiro vê as 2 contas a receber geradas pelo pedido.
 *
 *  ATENÇÃO: grava de verdade no banco (1 pedido concluído, baixa de estoque
 *  e 2 contas a receber). Para voltar aos dados de exemplo, importe de novo
 *  o banco/agrocoffee.sql.
 * ========================================================================== */

const { describe, it, before, after } = require("node:test");
const {
    BASE, By, assert, abrirNavegador, ir, entrar, sair, preencher, clicar, enviar,
    mensagem, textoDaPagina, foto,
} = require("./apoio");

describe("Fluxo completo: pedido do cliente até a conta a receber", () => {
    let d;
    let numeroPedido;

    before(async () => {
        d = await abrirNavegador();
    });

    after(async () => {
        await d.quit();
    });

    it("1. cliente faz o pedido de um produto em estoque", async () => {
        await entrar(d, "cliente");
        await ir(d, "produto.php?fun=listar");

        // Primeiro card sem o selo "Sob encomenda" = produto com estoque
        const cards = await d.findElements(By.css(".cardProduto"));
        let detalhes = "";
        for (const card of cards) {
            const encomenda = await card.findElements(By.css(".status.amarelo"));
            if (encomenda.length == 0) {
                detalhes = await card.findElement(By.linkText("Ver detalhes")).getAttribute("href");
                break;
            }
        }
        assert.ok(detalhes, "nenhum produto com estoque no catálogo (dê entrada no estoque antes de rodar)");
        await ir(d, detalhes.replace(BASE, ""));

        await preencher(d, { quantidade: 1 });
        await foto(d, "fluxo-1-produto");
        await clicar(d, By.xpath("//button[normalize-space()='Fazer pedido']"));

        assert.match(await mensagem(d), /Pedido enviado!/);
        // "Meus pedidos": o pedido novo é o de maior número
        const numeros = (await textoDaPagina(d)).match(/#(\d+)/g).map((n) => Number(n.slice(1)));
        numeroPedido = Math.max(...numeros);
        await foto(d, "fluxo-2-meus-pedidos");
        await sair(d);
    });

    it("2. vendedor conclui o pedido em 2 parcelas", async () => {
        await entrar(d, "vendedor");
        await ir(d, "pedido.php?fun=exibir&id=" + numeroPedido);
        assert.match(await textoDaPagina(d), /Pendente/);

        await preencher(d, { parcelas: 2 });
        await foto(d, "fluxo-3-concluir");
        await enviar(d, "concluir");

        assert.match(await mensagem(d), /Pedido concluído\. Estoque baixado e 2 contas a receber geradas/);
        await foto(d, "fluxo-4-concluido");
        await sair(d);
    });

    it("3. financeiro vê as 2 contas a receber do pedido", async () => {
        await entrar(d, "financeiro");
        await ir(d, "conta.php?fun=listar&tipo=Receber&status=Aberta");

        const texto = await textoDaPagina(d);
        const contas = texto.match(new RegExp("Venda do pedido #" + numeroPedido + "\\b", "g")) || [];
        assert.equal(contas.length, 2, "esperava 2 contas a receber do pedido #" + numeroPedido);
        await foto(d, "fluxo-5-contas");
        await sair(d);
    });
});
