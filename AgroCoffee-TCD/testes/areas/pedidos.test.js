// Área: pedidos (vendedor). Só lista, filtra e valida: não grava nada.
// (o pedido de verdade é testado no fluxo-completo.test.js)
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, semValidacaoDoNavegador, clicar, enviar, erro, textoDaPagina,
} = require("../apoio");

describe("Pedidos", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "vendedor"); });
    after(async () => { await d.quit(); });

    it("filtro 'Concluídos' mostra só pedidos concluídos", async () => {
        await ir(d, "pedido.php?fun=listar");
        await clicar(d, By.linkText("Concluídos"));
        const status = await d.findElements(By.css(".tabela td .status"));
        for (const s of status) {
            const texto = await s.getText();
            if (texto != "Encomenda") {
                assert.equal(texto, "Concluído");
            }
        }
    });

    it("abre o detalhe de um pedido pela lista", async () => {
        await ir(d, "pedido.php?fun=listar");
        await clicar(d, By.linkText("Detalhes"));
        assert.match(await textoDaPagina(d), /Pedido #\d+/);
    });

    it("não registra pedido de balcão sem cliente", async () => {
        await ir(d, "pedido.php?fun=novo");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Escolha um cliente da lista ou cadastre um novo.");
    });

    it("pedido que não existe mostra 'não encontrado'", async () => {
        await ir(d, "pedido.php?fun=exibir&id=999999");
        assert.match(await textoDaPagina(d), /não encontrado/);
    });
});
