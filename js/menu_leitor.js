$(function () {
    const $container = $('#menuLeitor, .menu-leitor');
    if (!$container.length) return;

    $.ajax({
        url: '../php/menu_leitor.php',
        type: 'GET',
        dataType: 'json'
    }).done(function (res) {
        if (!res || !res.ok || !Array.isArray(res.opcoes)) return;

        const html = res.opcoes.map(item => `
            <li class="nav-item menu-leitor-item" data-menu-id="${item.id}">
                <a class="nav-link" href="${item.url}">${item.label}</a>
            </li>
        `).join('');

        $container.html(html);
    });
});
