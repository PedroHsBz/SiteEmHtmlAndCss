// Área: fornecedores (vendedor). Fornecedor não tem exclusão, então este teste não grava nada.
const { describe, it, before, after } = require("node:test");
const { By, assert, abrirNavegador, ir, entrar, semValidacaoDoNavegador, enviar, erro, textoDaPagina } = require("../apoio");

describe("Fornecedores", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "vendedor"); });
    after(async () => { await d.quit(); });

    it("lista os fornecedores", async () => {
        await ir(d, "fornecedor.php?fun=listar");
        const linhas = await d.findElements(By.css(".tabela tr"));
        assert.ok(linhas.length > 1, "a lista de fornecedores está vazia");
    });

    it("não salva sem nome e telefone", async () => {
        await ir(d, "fornecedor.php?fun=salvar");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Informe o nome e o telefone.");
    });

    it("fornecedor que não existe mostra 'não encontrado'", async () => {
        await ir(d, "fornecedor.php?fun=salvar&id=999999");
        assert.match(await textoDaPagina(d), /não encontrado/);
    });
});
