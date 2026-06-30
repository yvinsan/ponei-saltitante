$(document).ready(function() {

    $("#formContato").on("submit", function(event) {

        let formValido = true;

        let nome = $("#nome").val().trim();
        let email = $("#email").val().trim();
        let assunto = $("#assunto").val().trim();
        let mensagem = $("#mensagem").val().trim();

        if (nome === "") {
            $("#nome").addClass("is-invalid");
            formValido = false;
        } else {
            $("#nome").removeClass("is-invalid");
        }

        let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "" || !regexEmail.test(email)) {
            $("#email").addClass("is-invalid");
            formValido = false;
        } else {
            $("#email").removeClass("is-invalid");
        }

        if (assunto === "") {
            $("#assunto").addClass("is-invalid");
            formValido = false;
        } else {
            $("#assunto").removeClass("is-invalid");
        }

        if (mensagem === "") {
            $("#mensagem").addClass("is-invalid");
            formValido = false;
        } else {
            $("#mensagem").removeClass("is-invalid");
        }

        if (!formValido) {
            event.preventDefault();
        }

    });

});
