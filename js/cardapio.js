$(document).ready(function () {

    /*$(".btn-filtro").hover(function () {

        let regiao = $(this).attr("data-filtro");

        if (regiao === 'todos') {

            $(".secao-regiao").show();

        } else {

            $(".secao-regiao").hide();
            $("[data-regiao='" + regiao + "']").show();

        }

    });

    $()*/

    /*$(".secao-filtros").hide();

    $("[data-filtro='hamburgueres']").click(function () {

        $(".secao-filtros").show();
    });

    $("[data-filtro='acompanhamentos']").click(function () {
        $(".secao-hamburgueres").hide();
        $(".secao-bebidas").hide();
        $(".secao-sobremesas").hide();
        $(".secao-filtros").hide();
    });*/

   $(".secao-filtros").hide();

    $(".btn-filtro-primario").click(function () {

        let secao = $(this).attr("data-filtro");

        $(".btn-filtro-primario").removeClass("ativo");

        $(".secao").hide();
        $("[data-secao='" + secao + "']").show();

        $(this).addClass("ativo");

        if (secao === "hamburgueres") {
            $(".secao-filtros").show();
            $(".secao-regiao").show();
            $(".btn-filtro-secundario").removeClass("ativo");
            $("[data-filtro='todos']").addClass("ativo");
        } else {
            $(".secao-filtros").hide();
        }

    });

    $(".btn-filtro-secundario").click(function () {

        let regiao = $(this).attr("data-filtro");

        $(".btn-filtro-secundario").removeClass("ativo");
        $(this).addClass("ativo");

        if (regiao === "todos") {
            $(".secao-regiao").show();
        } else {
            $(".secao-regiao").hide();
            $("[data-regiao='" + regiao + "']").show();
        }

    });

});