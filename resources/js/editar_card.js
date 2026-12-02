$(document).ready(function () {
    $("#salvar").click(function () {


        let file = $("#imagem")[0].files[0];
        if (file && file.size > 1000000000) {
            swal.fire({
                icon: 'warning',
                title: 'Imagem muito grande',
                text: 'O arquivo deve ter no máximo 100MB.'
            });
            return;
        }
        let formData = new FormData();
        let token = $.cookie("token");
        let funcionario_id = $.cookie("funcionario_id");
        console.log(token);
        console.log(funcionario_id);
        if (file) {

            formData.append("imagem", file);

        }

        formData.append("nome", $("#titulo").val());
        formData.append("descricao", $("#descricao").val());
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);
        formData.append("id_coluna", $("#id_coluna").val());
        formData.append("card_id", $("#id_card").val());



        $.ajax({

            type: "PUT",
            url: "../api/editar_card",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                if (response.erro == 'n') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                    }).then(() => {
                        window.location.reload();
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: 'Ocorreu um erro ao cadastrar o aviso.'
                    });
                }

            }

        });


    });

});