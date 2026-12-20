document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-confirm-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Tem a certeza que deseja excluir este registo?')) {
                e.preventDefault();
            }
        });
    });
});