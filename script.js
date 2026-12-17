// Switch between the login and register forms without reloading
document.querySelectorAll('[data-show]').forEach(function (link) {
    link.addEventListener('click', function (event) {
        event.preventDefault();
        document.querySelectorAll('.card form').forEach(function (form) {
            form.hidden = form.id !== link.dataset.show;
        });
        document.querySelectorAll('.msg').forEach(function (msg) { msg.remove(); });
    });
});
