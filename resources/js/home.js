  $(document).ready(function () {
    
});

function deleta_card(card_id) {
    let funcionario_id = $.cookie('funcionario_id');
    let token = $.cookie('token');

    $.ajax({
        type: "DELETE",
        url: "/api/deletar_card",
        data: {
            id: card_id,
            funcionario_id: funcionario_id,
            token: token
        },
        dataType: "json",
        success: function (response) {
            if (response.erro == 'n') {
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: 'Solicitação deletada com sucesso.'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Erro ao deletar solicitação.'
                });
            }
        }
    });

}

window.deleta_card = deleta_card;