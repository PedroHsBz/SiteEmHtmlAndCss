// Área: cadastro de produtos (vendedor). Cria um produto de teste e o exclui no fim.
const path = require("node:path");
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, preencher, semValidacaoDoNavegador, clicar, enviar,
    mensagem, erro, linkNaLinha,
} = require("../apoio");

const MODELO = "Selenium " + Date.now();
const FOTO = path.resolve(__dirname, "../../assets/img/card1.jpg");

describe("Produtos", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "vendedor"); });
    after(async () => { await d.quit(); });

    it("não salva sem marca e modelo", async () => {
        await ir(d, "produto.php?fun=salvar");
        await semValidacaoDoNavegador(d);
        await enviar(d);
        assert.equal(await erro(d), "Informe a marca e o modelo.");
    });

    it("não salva com preço zero", async () => {
        await ir(d, "produto.php?fun=salvar");
        await semValidacaoDoNavegador(d);
        await preencher(d, { marca: "Teste", modelo: MODELO, preco: 0 });
        await enviar(d);
        assert.equal(await erro(d), "Informe um preço maior que zero.");
    });

    it("cadastra um produto com foto", async () => {
        await ir(d, "produto.php?fun=salvar");
        await preencher(d, { marca: "Teste", modelo: MODELO, preco: 1000, imagem: FOTO });
        await enviar(d);
        assert.match(await mensagem(d), new RegExp(MODELO + " cadastrado"));
    });

    it("altera o preço do produto", async () => {
        await ir(d, "produto.php?fun=gerenciar&busca=" + encodeURIComponent(MODELO));
        await clicar(d, linkNaLinha(MODELO, "Alterar"));
        await preencher(d, { preco: 1500 });
        await enviar(d);
        assert.match(await mensagem(d), /alterado/);
    });

    it("exclui o produto de teste (confirmando no botão)", async () => {
        await ir(d, "produto.php?fun=gerenciar&busca=" + encodeURIComponent(MODELO));
        await clicar(d, linkNaLinha(MODELO, "Excluir"));
        await clicar(d, By.css('button[name="confirmar"]'));
        assert.match(await mensagem(d), /excluído/);
    });
});
