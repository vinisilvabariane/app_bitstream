$(document).ready(async () => {
    $('#toggle-type').click(() => {
        const password = $('#password');
        const icon = $('#toggle-icon');
        const isPassword = password.attr('type') === 'password';
        password.attr('type', isPassword ? 'text' : 'password');
        icon.toggleClass('bx-low-vision bx-show');
    });

    $('#login').submit(async function (event) {
        event.preventDefault();

        const formData = new FormData(this);
        fetch('/app_bitstream/configs/Router.php?action=login',
            {
             
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.href = '/app_bitstream/views/home';
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Usuário ou Senha Incorretos!',
                        text: 'Verifique suas credenciais de acesso.',
                        confirmButtonText: 'Fechar',
                        allowOutsideClick: false,
                        allowEscapeKey: true,
                        willClose: () => location.reload()
                    });
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Contate o time de desenvolvimento.',
                    confirmButtonText: 'Fechar',
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                    willClose: () => location.reload()
                });
            });
    });
});
