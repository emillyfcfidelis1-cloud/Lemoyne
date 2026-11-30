$(document).ready(function () {

    $("#salvar").click(function () {

        $.ajax({
            type: "POST",
            url: "../api/coluna_cadastro_api",
            data: {
                descricao: $("#descricao").val(),


            },
            success: function (response) {
                console.log(response);
                if (response.erro == 'n') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: 'Coluna cadastrada'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Ocorreu um erro'
                    });
                }

            }

        });
    });

});