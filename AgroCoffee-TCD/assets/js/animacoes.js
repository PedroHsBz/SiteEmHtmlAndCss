/* ==========================================================================
 *  animacoes.js (jQuery)
 *  - Revela cards, títulos e caixas quando entram na tela (rolagem).
 *  - Deixa o cabeçalho com sombra depois que a página rola.
 *  - Move a pílula do menu do usuário.
 *  - Liga o botão de imprimir do relatório.
 *  - Prepara as tabelas de lista para virarem cartões no celular.
 *  O CSS só esconde os elementos se este script rodar (classe .js no <html>).
 *  Precisa do jQuery carregado antes (assets/js/jquery/).
 * ========================================================================== */

$("html").addClass("js");

$(function () {
    // Mesma lista usada no style.css
    var seletor = ".card, .cardProduto, .atalho, .caixaResumo, section:not(.hero) > h2, .headline, #contato > p, #contato > a";
    var $elementos = $(seletor);

    // Atraso em cascata para itens que estão lado a lado (cards da mesma grade)
    $elementos.each(function () {
        var posicao = $(this).parent().children(seletor).index(this);
        this.style.setProperty("--atraso", (posicao % 4) * 0.12 + "s");
    });

    if ("IntersectionObserver" in window) {
        var observador = new IntersectionObserver(function (entradas) {
            $.each(entradas, function (i, entrada) {
                if (entrada.isIntersecting) {
                    $(entrada.target).addClass("visivel");
                    observador.unobserve(entrada.target);
                }
            });
        }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });

        $elementos.each(function () {
            observador.observe(this);
        });
    } else {
        $elementos.addClass("visivel");
    }

    // Cabeçalho muda depois que a página rola um pouco
    var $cabecalho = $("header");
    function verificar() {
        $cabecalho.toggleClass("rolou", $(window).scrollTop() > 20);
    }
    $(window).on("scroll", verificar);
    verificar();

    // Botão "Imprimir / salvar PDF" do relatório financeiro
    $("#botaoImprimir").on("click", function () {
        window.print();
    });

    // Tabelas de lista viram cartões no celular (CSS no @media 640px):
    // cada célula ganha o nome da sua coluna em data-label.
    $(".tabela").each(function () {
        var $titulos = $(this).find("tr").first().children();
        if ($titulos.filter("td").length > 0) {
            return;   // ficha com título ao lado do valor: fica como está
        }
        var nomes = $titulos.map(function () {
            return $(this).text().trim();
        }).get();
        $(this).addClass("cartoes").find("tr").slice(1).each(function () {
            $(this).children("td").each(function (i) {
                $(this).attr("data-label", nomes[i] || "");
            });
        });
    });

    // Barra do usuário com destaque: a pílula desliza até o link
    // sob o mouse (ou com foco do teclado) e volta para a página atual.
    var $barra = $(".barraUsuario");
    var $pilula = $barra.find(".pilula");
    if ($pilula.length == 0) {
        return;
    }
    var $ativo = $barra.find("a.ativo");

    function moverPara($link) {
        if ($link.length == 0 || $link[0].offsetWidth === 0) {   // menu fechado ou sem link ativo
            $pilula.css("opacity", 0);
            return;
        }
        $pilula.css({
            opacity: 1,
            width: $link[0].offsetWidth + "px",
            height: $link[0].offsetHeight + "px",
            transform: "translate(" + $link[0].offsetLeft + "px, " + $link[0].offsetTop + "px)"
        });
    }

    // Primeira posição sem animação (não "voa" do canto)
    function moverSemAnimacao() {
        $pilula.addClass("semTransicao");
        moverPara($ativo);
        requestAnimationFrame(function () {
            $pilula.removeClass("semTransicao");
        });
    }

    $barra.on("mouseenter focus", "a", function () {
        moverPara($(this));
    });
    $barra.on("mouseleave", function () {
        moverPara($ativo);
    });
    $barra.on("focusout", function (e) {
        if (!$.contains(this, e.relatedTarget)) {
            moverPara($ativo);
        }
    });

    // Abrir e fechar o menu: botão ☰, clique fora ou Esc (aria-expanded para o leitor de tela)
    var $botaoMenu = $("#menuUsuario");
    function abrirMenu(abrir) {
        $barra.toggleClass("show", abrir);
        $botaoMenu.attr("aria-expanded", abrir);
        if (abrir) {
            moverSemAnimacao();
        }
    }
    $botaoMenu.on("click", function (e) {
        e.stopPropagation();
        abrirMenu(!$barra.hasClass("show"));
    });
    $(document).on("click", function (e) {
        if (!$.contains($barra[0], e.target)) {
            abrirMenu(false);
        }
    });
    $(document).on("keydown", function (e) {
        if (e.key === "Escape" && $barra.hasClass("show")) {
            abrirMenu(false);
            $botaoMenu.trigger("focus");
        }
    });

    $(window).on("resize", function () {
        moverPara($ativo);
    });

    moverSemAnimacao();
});
