/* ==========================================================================
 *  apoio.js
 *  Funções usadas por todos os testes: abrir o Chrome, entrar com um perfil,
 *  preencher e enviar formulários, ler as mensagens e conferir que a página
 *  não mostrou erro do PHP.
 *
 *  Variáveis de ambiente (opcionais):
 *    BASE_URL  endereço do sistema (padrão: localhost/SiteEmHtmlOrCss/AgroCoffee-TCD/)
 *    HEADLESS  1 = roda sem abrir a janela do Chrome
 *    DEVAGAR   milissegundos de pausa entre os passos (para apresentar)
 * ========================================================================== */

const fs = require("node:fs");
const path = require("node:path");
const assert = require("node:assert/strict");
const { Builder, By, until } = require("selenium-webdriver");
const chrome = require("selenium-webdriver/chrome");

const BASE = process.env.BASE_URL || "http://localhost/SiteEmHtmlOrCss/AgroCoffee-TCD/";
const SENHA = "agro123";
const USUARIOS = {
    cliente: "cliente@agrocoffee.test",
    vendedor: "vendedor@agrocoffee.test",
    financeiro: "financeiro@agrocoffee.test",
    gerente: "gerente@agrocoffee.test",
};

async function abrirNavegador() {
    const opcoes = new chrome.Options().addArguments("--window-size=1280,900");
    if (process.env.HEADLESS) {
        opcoes.addArguments("--headless=new");
    }
    return new Builder().forBrowser("chrome").setChromeOptions(opcoes).build();
}

async function pausa() {
    const ms = Number(process.env.DEVAGAR || 0);
    if (ms > 0) {
        await new Promise((r) => setTimeout(r, ms));
    }
}

// Toda página aberta passa por aqui: nenhuma pode mostrar erro do PHP
async function semErroPHP(d) {
    const html = await d.getPageSource();
    assert.doesNotMatch(html, /Fatal error|Warning:|Notice:|Deprecated:|Parse error/, "a página mostrou erro do PHP");
}

async function ir(d, caminho) {
    await d.get(BASE + caminho);
    await semErroPHP(d);
    await pausa();
}

async function entrar(d, perfil) {
    await ir(d, "usuario.php?fun=logar");
    await preencher(d, { email: USUARIOS[perfil], senha: SENHA });
    await clicar(d, By.css('button[name="enviar"]'));
    await d.wait(until.urlContains("fun=inicio"), 5000, "o login de " + perfil + " não abriu a página inicial");
}

async function sair(d) {
    await ir(d, "usuario.php?fun=sair");
}

// Preenche campos pelo name. Datas e selects recebem o valor direto.
async function preencher(d, campos) {
    for (const [nome, valor] of Object.entries(campos)) {
        const el = await d.findElement(By.name(nome));
        const tipo = (await el.getAttribute("type")) || "";
        const tag = await el.getTagName();
        if (tipo === "file") {
            await el.sendKeys(valor);
        } else if (tag === "select" || tipo === "date") {
            await d.executeScript(
                "arguments[0].value = arguments[1]; arguments[0].dispatchEvent(new Event('change', {bubbles: true}));",
                el, String(valor));
        } else {
            await el.clear();
            await el.sendKeys(String(valor));
        }
    }
    await pausa();
}

// Desliga a validação do navegador (required, type=email...) para testar a do servidor
async function semValidacaoDoNavegador(d) {
    await d.executeScript("document.querySelectorAll('form').forEach(function (f) { f.noValidate = true; });");
}

// Clica e espera a próxima página carregar
async function clicar(d, localizador) {
    const html = await d.findElement(By.css("html"));
    await d.findElement(localizador).click();
    await d.wait(until.stalenessOf(html), 10000, "a página não mudou depois do clique");
    await semErroPHP(d);
    await pausa();
}

async function enviar(d, nomeBotao = "enviar") {
    await clicar(d, By.css('button[name="' + nomeBotao + '"]'));
}

async function mensagem(d) {
    const el = await d.findElements(By.css(".mensagem"));
    if (el.length == 0) {
        return "";
    }
    return el[0].getText();
}

async function erro(d) {
    const el = await d.findElements(By.css(".erro"));
    if (el.length == 0) {
        return "";
    }
    return el[0].getText();
}

async function textoDaPagina(d) {
    return d.findElement(By.css("body")).getText();
}

// Link de uma linha da tabela: a linha que contém "texto", o link com o rótulo dado
function linkNaLinha(texto, rotulo) {
    return By.xpath("//tr[td[contains(., '" + texto + "')]]//a[normalize-space()='" + rotulo + "']");
}

// Print da tela em testes/prints/ (para o seminário e para ver falhas)
async function foto(d, nome) {
    const pasta = path.join(__dirname, "prints");
    fs.mkdirSync(pasta, { recursive: true });
    fs.writeFileSync(path.join(pasta, nome + ".png"), await d.takeScreenshot(), "base64");
}

module.exports = {
    BASE, By, until, assert,
    abrirNavegador, ir, entrar, sair, preencher, semValidacaoDoNavegador,
    clicar, enviar, mensagem, erro, textoDaPagina, linkNaLinha, foto,
};
