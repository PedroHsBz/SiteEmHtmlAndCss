# Testes automatizados do AgroCoffee (Selenium WebDriver)

Os testes abrem o Google Chrome e usam o sistema como uma pessoa:
clicam, preenchem formulários e conferem as mensagens na tela.

## Como rodar

Pré-requisitos: XAMPP com **Apache e MySQL ligados**, Google Chrome e Node.js 20+.

```powershell
cd C:\xampp\htdocs\SiteEmHtmlOrCss\AgroCoffee-TCD\testes
npm install          # só na primeira vez
npm test             # roda tudo
npm run fluxo        # só o fluxo completo (para o seminário)
npm run areas        # só os testes isolados de cada área
```

Opções (variáveis de ambiente, no PowerShell):

```powershell
$env:DEVAGAR=800; npm run fluxo     # pausa de 0,8 s entre os passos (para apresentar)
$env:HEADLESS=1; npm test           # roda sem abrir a janela do Chrome
```

## O que cada teste cobre

| Arquivo | Perfil | O que testa | Grava no banco? |
|---|---|---|---|
| `fluxo-completo.test.js` | cliente → vendedor → financeiro | Cliente faz pedido, vendedor conclui em 2 parcelas, financeiro vê as 2 contas a receber | **Sim** (1 pedido e 2 contas) |
| `areas/acesso.test.js` | todos | Senha errada, menu de cada perfil, acesso negado | Não |
| `areas/catalogo.test.js` | visitante | Lista, busca, busca vazia, ficha do produto, produto inexistente | Não |
| `areas/produtos.test.js` | vendedor | Validações, cadastrar com foto, alterar, excluir | Não (cria e exclui) |
| `areas/clientes.test.js` | vendedor | Validações, CPF inválido, cadastrar, buscar, alterar, excluir | Não (cria e exclui) |
| `areas/fornecedores.test.js` | vendedor | Lista, validação, fornecedor inexistente | Não |
| `areas/pedidos.test.js` | vendedor | Filtro por status, detalhe, validação do pedido de balcão | Não |
| `areas/orcamentos.test.js` | vendedor | Lista e detalhe, validação, vendedor não aprova | Não |
| `areas/contas.test.js` | financeiro | Totais, filtro "A pagar", validação, relatório com datas inválidas | Não |
| `areas/usuarios.test.js` | gerente | Senha curta, gerente não desativa a si mesmo, "ativar" por link não muda nada | Não |

Toda página aberta também é conferida contra erro do PHP (Fatal, Warning, Notice).

Para voltar o banco aos dados de exemplo depois do fluxo completo,
importe de novo o `banco/agrocoffee.sql` no phpMyAdmin.

O fluxo completo salva prints de cada passo em `testes/prints/` (bom para os slides).
