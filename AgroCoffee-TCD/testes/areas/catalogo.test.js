// Área: catálogo público (visitante). Não grava nada.
const { describe, it, before, after } = require("node:test");
const { By, assert, abrirNavegador, ir, preencher, clicar, textoDaPagina } = require("../apoio");

describe("Catálogo", () => {
    let d;
    before(async () => { d = await abrirNavegador(); });
    after(async () => { await d.quit(); });

    it("lista os produtos com foto, preço e botão de detalhes", async () => {
        await ir(d, "produto.php?fun=listar");
        const cards = await d.findElements(By.css(".cardProduto"));
        assert.ok(cards.length > 0, "o catálogo está vazio");
        for (const card of cards) {
            assert.match(await card.findElement(By.css(".preco")).getText(), /^R\$\s[\d.]+,\d{2}$/);
            assert.ok(await card.findElement(By.css("img")).getAttribute("src"));
        }
    });

    it("busca por marca mostra só os produtos daquela marca", async () => {
        await ir(d, "produto.php?fun=listar");
        await preencher(d, { busca: "Case" });
        await clicar(d, By.css(".busca button"));
        const nomes = await d.findElements(By.css(".cardProduto h3"));
        assert.ok(nomes.length > 0, "a busca por Case não achou nada");
        for (const nome of nomes) {
            assert.match(await nome.getText(), /Case/);
        }
    });

    it("busca sem resultado não quebra a página", async () => {
        await ir(d, "produto.php?fun=listar&busca=zzzzNadaAqui");
        assert.equal((await d.findElements(By.css(".cardProduto"))).length, 0);
    });

    it("detalhe mostra a ficha e pede login ao visitante", async () => {
        await ir(d, "produto.php?fun=listar");
        await clicar(d, By.linkText("Ver detalhes"));
        const texto = await textoDaPagina(d);
        assert.match(texto, /MARCA/i);
        assert.match(texto, /Entre para fazer o pedido/);
    });

    it("produto que não existe mostra 'não encontrado'", async () => {
        await ir(d, "produto.php?fun=exibir&id=999999");
        assert.match(await textoDaPagina(d), /não encontrado/);
    });
});
