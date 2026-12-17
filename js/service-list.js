// Список дочерних услуг: показываем 4, остальное по кнопке
document.querySelectorAll('.show_service_list').forEach(function (btn) {
    var list = btn.previousElementSibling;
    if (!list || !list.classList.contains('service-list')) return;
    var limit = 4;

    function collapsedHeight() {
        var last = list.children[limit - 1];
        return last.offsetTop + last.offsetHeight;
    }

    function update() {
        list.style.maxHeight = (btn.classList.contains('active') ? list.scrollHeight : collapsedHeight()) + 'px';
    }

    list.style.position = 'relative';
    list.style.overflow = 'hidden';
    list.style.transition = 'max-height .5s ease';
    update();

    window.addEventListener('resize', update);

    btn.addEventListener('click', function () {
        var open = btn.classList.toggle('active');
        btn.textContent = open ? 'Скрыть' : 'Смотреть все';
        update();
        if (!open) {
            window.scrollTo({ top: list.getBoundingClientRect().top + window.pageYOffset - 100, behavior: 'smooth' });
        }
    });
});
