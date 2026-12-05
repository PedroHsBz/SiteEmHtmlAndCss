<?php
/* ============================================================
    base.php
    Camada: VISÃO -> Layout
    Rodapé usado por TODAS as páginas.
   ============================================================ */
?>
<footer class="rodape">
    <div class="container">
        <div class="rodapeSup">
            <div class="logo-rodape">
                <p class="agencia">AgroCoffee</p>
                <p>Referência em máquinas agrícolas</p>
            </div>
            <div>
                <h4 class="tituloRodape">Categorias</h4>
                <p><a href="produto.php?fun=listar&busca=Tratores">Tratores</a></p>
                <p><a href="produto.php?fun=listar&busca=Implementos">Implementos</a></p>
            </div>
            <div>
                <h4 class="tituloRodape">Contato</h4>
                <p>contato@agrocoffee.com.br</p>
                <p>(34) 99999-0000</p>
                <p>Seg a Sex, 8h às 18h</p>
            </div>
        </div>
        <div class="rodapeInf">
            <p>© 2026 AgroCoffee. Projeto fictício para fins didáticos. · <a href="pagina.php?fun=creditos">Créditos das imagens</a></p>
        </div>
    </div>
</footer>

<?php
// O botão flutuante do WhatsApp aparece só nas páginas públicas do site
// (início, sobre, serviços, catálogo e produto). Nas telas do menu do
// usuário (pedidos, contas, cadastros...) ele não aparece.
$paginaAtual = basename($_SERVER["SCRIPT_NAME"]);
$funAtual    = "";
if (isset($_GET["fun"])) {
    $funAtual = $_GET["fun"];
}
$paginaPublica = $paginaAtual == "index.php" || $paginaAtual == "pagina.php"  || ($paginaAtual == "produto.php" && in_array($funAtual, array("", "listar", "exibir")));
?>
<?php if ($paginaPublica): ?>
    <a class="whats" href="https://wa.me/5534999990000" target="_blank" rel="noopener" aria-label="Falar com a loja pelo WhatsApp (abre em outra aba)"><img src="assets/img/whatsapp.png" alt=""></a>
<?php endif; ?>
</body>

</html>