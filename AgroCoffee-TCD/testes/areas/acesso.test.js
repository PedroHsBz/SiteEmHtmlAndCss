// Área: login, menu de cada perfil e bloqueio de telas. Não grava nada.
const { describe, it, before, after } = require("node:test");
const { By, assert, abrirNavegador, ir, entrar, sair, preencher, enviar, erro, textoDaPagina } = require("../apoio");

// Links que cada perfil deve ver no menu do usuário
const MENU = {
    cliente: ["usuario.php?fun=inicio", "pedido.php?fun=meus"],
    vendedor: ["pedido.php?fun=listar", "cliente.php?fun=listar", "produto.php?fun=gerenciar", "orcamento.php?fun=listar"],
    financeiro: ["produto.php?fun=gerenciar", "conta.php?fun=listar", "conta.php?fun=relatorio"],
    gerente: ["pedido.php?fun=listar", "conta.php?fun=listar", "usuario.php?fun=listar"],
};

async function linksDoMenu(d) {
    const links = await d.findElements(By.css(".barraUsuario a"));
    return Promise.all(links.map((a) => a.getAttribute("href")));
}

describe("Acesso", () => {
    let d;
    before(async () => { d = await abrirNavegador(); });
    after(async () => { await d.quit(); });

    it("recusa senha errada", async () => {
        await ir(d, "usuario.php?fun=logar");
        await preencher(d, { email: "gerente@agrocoffee.test", senha: "senhaErrada" });
        await enviar(d);
        assert.equal(await erro(d), "E-mail ou senha incorretos.");
    });

    for (const perfil of Object.keys(MENU)) {
        it(perfil + " entra e vê os links do seu perfil", async () => {
            await entrar(d, perfil);
            const links = (await linksDoMenu(d)).join(" ");
            for (const esperado of MENU[perfil]) {
                assert.ok(links.includes(esperado), perfil + " deveria ver " + esperado);
            }
            await sair(d);
        });
    }

    it("cliente não vê nem abre telas de funcionário", async () => {
        await entrar(d, "cliente");
        const links = (await linksDoMenu(d)).join(" ");
        assert.ok(!links.includes("conta.php"), "cliente não deveria ver Contas");
        await ir(d, "conta.php?fun=listar");
        assert.match(await textoDaPagina(d), /Acesso negado/);
        await sair(d);
    });

    it("visitante não abre telas internas", async () => {
        await ir(d, "pedido.php?fun=listar");
        assert.match(await textoDaPagina(d), /Acesso negado/);
    });
});
