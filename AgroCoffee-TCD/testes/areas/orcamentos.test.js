// Área: orçamentos de reposição (vendedor). Só lista e valida: não grava nada.
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, semValidacaoDoNavegador, clicar, enviar, erro, textoDaPagina,
} = require("../apoio");

describe("Orçamentos", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "vendedor"); });
    after(async () => { await d.quit(); });

    it("lista os orçamentos e abre o detalhe", async () => {
        await ir(d, "orcamento.php?fun=listar");
        const detalhes = await d.findElements(By.linkText("Detalhes"));
        if (detalhes.length == 0) {
            return;   // banco sem orçamentos: nada para abrir
        }
        await clicar(d, By.linkText("Detalhes"));
        assert.match(await textoDaPagina(d), /Orçamento #\d+/i);
    });

    it("não registra orçamento sem fornecedor", async () => {
        await ir(d, "orcamento.php?fun=cadastrar");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Escolha o fornecedor.");
    });

    it("vendedor não vê os botões de aprovar (só o gerente aprova)", async () => {
        await ir(d, "orcamento.php?fun=listar");
        assert.equal((await d.findElements(By.css('button[name="aprovar"]'))).length, 0);
    });
});
