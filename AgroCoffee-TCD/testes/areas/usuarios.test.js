// Área: usuários (gerente). Só valida: não grava nada.
const { describe, it, before, after } = require("node:test");
const {
    By, assert, abrirNavegador, ir, entrar, preencher, enviar, clicar, erro,
} = require("../apoio");

describe("Usuários", () => {
    let d;
    before(async () => { d = await abrirNavegador(); await entrar(d, "gerente"); });
    after(async () => { await d.quit(); });

    it("lista os usuários com a situação de cada um", async () => {
        await ir(d, "usuario.php?fun=listar");
        const status = await d.findElements(By.css(".tabela .status"));
        assert.ok(status.length > 0);
    });

    it("não cadastra funcionário com senha curta", async () => {
        await ir(d, "usuario.php?fun=salvar");
        await preencher(d, { nome: "Teste Selenium", email: "selenium" + Date.now() + "@agrocoffee.test", perfil: "vendedor", senha: "123" });
        await enviar(d);
        assert.equal(await erro(d), "A senha precisa ter pelo menos 6 caracteres.");
    });

    it("gerente não consegue desativar a si mesmo", async () => {
        await ir(d, "usuario.php?fun=listar");
        await clicar(d, By.xpath("//tr[td[contains(., 'gerente@agrocoffee.test')]]//button[normalize-space()='Desativar']"));
        assert.equal(await erro(d), "Você não pode desativar o seu próprio usuário.");
    });

    it("abrir 'ativar' por link não muda nada (só com o botão)", async () => {
        await ir(d, "usuario.php?fun=ativar&id=2&ativo=0");
        assert.equal(await erro(d), "");
        assert.equal((await d.findElements(By.css(".mensagem"))).length, 0);
    });
});
