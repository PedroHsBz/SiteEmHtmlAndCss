// Área: contas a pagar e a receber (financeiro). Só filtra e valida: não grava nada.
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, semValidacaoDoNavegador, enviar, erro, textoDaPagina,
} = require("../apoio");

describe("Contas", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "financeiro"); });
    after(async () => { await d.quit(); });

    it("mostra os totais em aberto", async () => {
        await ir(d, "conta.php?fun=listar");
        const totais = await d.findElements(By.css(".resumoContas .caixaResumo strong"));
        assert.equal(totais.length, 2);
        for (const t of totais) {
            assert.match(await t.getText(), /^R\$\s[\d.]+,\d{2}$/);
        }
    });

    it("filtro 'A pagar' mostra só contas a pagar", async () => {
        await ir(d, "conta.php?fun=listar&tipo=Pagar");
        const tipos = await d.findElements(By.css(".tabela .tipoConta"));
        for (const t of tipos) {
            assert.equal(await t.getText(), "A PAGAR");
        }
    });

    it("não cadastra conta sem descrição", async () => {
        await ir(d, "conta.php?fun=cadastrar");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Informe a descrição.");
    });

    it("relatório abre com o período e aguenta datas inválidas", async () => {
        await ir(d, "conta.php?fun=relatorio");
        assert.match(await textoDaPagina(d), /Relatório financeiro/);
        await ir(d, "conta.php?fun=relatorio&de=2026-13-45&ate=abc");
        assert.match(await textoDaPagina(d), /Relatório financeiro/);
    });
});
