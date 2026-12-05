// Área: clientes do balcão (vendedor). Cria um cliente de teste e o exclui no fim.
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, preencher, semValidacaoDoNavegador, clicar, enviar,
    mensagem, erro, linkNaLinha, textoDaPagina,
} = require("../apoio");

const NOME = "Cliente Selenium " + Date.now();

describe("Clientes", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "vendedor"); });
    after(async () => { await d.quit(); });

    it("não salva sem nome e telefone", async () => {
        await ir(d, "cliente.php?fun=salvar");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Informe o nome e o telefone.");
    });

    // A regra do sistema: CPF com 11 números (não confere os dígitos verificadores)
    it("recusa CPF com quantidade errada de números", async () => {
        await ir(d, "cliente.php?fun=salvar");
        await preencher(d, { nome: NOME, telefone: "(34) 99999-1111", cpf_cnpj: "123.456.789" });
        await enviar(d);
        assert.equal(await erro(d), "CPF inválido: pessoa física precisa de um CPF com 11 números.");
    });

    it("cadastra um cliente", async () => {
        await ir(d, "cliente.php?fun=salvar");
        await preencher(d, { nome: NOME, telefone: "(34) 99999-1111" });
        await enviar(d);
        assert.equal(await mensagem(d), "Cliente " + NOME + " cadastrado.");
    });

    it("acha o cliente na busca e abre a ficha", async () => {
        await ir(d, "cliente.php?fun=listar&busca=" + encodeURIComponent(NOME));
        await clicar(d, linkNaLinha(NOME, "Detalhes"));
        assert.match(await textoDaPagina(d), /ainda não fez pedidos/);
    });

    it("altera o telefone", async () => {
        await ir(d, "cliente.php?fun=listar&busca=" + encodeURIComponent(NOME));
        await clicar(d, linkNaLinha(NOME, "Alterar"));
        await preencher(d, { telefone: "(34) 98888-2222" });
        await enviar(d);
        assert.equal(await mensagem(d), "Cliente " + NOME + " alterado.");
    });

    it("exclui o cliente de teste (confirmando no botão)", async () => {
        await ir(d, "cliente.php?fun=listar&busca=" + encodeURIComponent(NOME));
        await clicar(d, linkNaLinha(NOME, "Excluir"));
        await clicar(d, By.css('button[name="confirmar"]'));
        assert.equal(await mensagem(d), "Cliente " + NOME + " excluído.");
    });
});
