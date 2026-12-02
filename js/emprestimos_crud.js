$(function () {
    const $tabelaBody = $('#tabelaEmprestimos tbody');
    const $filtroStatus = $('#filtroStatusEmprestimo');
    const $formCriar = $('#formEmprestimo');

    function legendaStatus(status) {
        if (status === 'atrasado') return 'Atrasado';
        if (status === 'entregue_no_prazo') return 'Entregue no prazo';
        if (status === 'entregue_com_atraso') return 'Entregue com atraso';
        return 'Em andamento';
    }

    function carregarEmprestimos() {
        if (!$tabelaBody.length) return;
        const status = $filtroStatus.length ? $filtroStatus.val() : 'todos';

        $.getJSON('../php/emprestimos_api.php', { acao: 'listar', status: status }, function (res) {
            if (!res || !res.ok || !Array.isArray(res.data)) {
                $tabelaBody.html('<tr><td colspan="6">Nenhum registro encontrado.</td></tr>');
                return;
            }

            if (res.data.length === 0) {
                $tabelaBody.html('<tr><td colspan="6">Nenhum empréstimo para o filtro selecionado.</td></tr>');
                return;
            }

            const linhas = res.data.map(item => `
                <tr data-id="${item.id}">
                    <td>
                        <span class="status-badge-linha">
                            <span class="status-circulo status-circulo-${item.cor_indicador}" title="${legendaStatus(item.status_emprestimo)}"></span>
                            <span>${legendaStatus(item.status_emprestimo)}</span>
                        </span>
                    </td>
                    <td>${item.leitor_nome}</td>
                    <td>${item.livro_titulo} (${item.numeroPatrimono})</td>
                    <td>${item.dataPrevistaDevolucao}</td>
                    <td>${item.dataEntrega || '-'}</td>
                    <td>
                        ${!item.dataEntrega ? `<button type="button" class="btn-devolver" data-id="${item.id}">Devolver</button>` : ''}
                        <button type="button" class="btn-excluir" data-id="${item.id}">Excluir</button>
                    </td>
                </tr>
            `).join('');

            $tabelaBody.html(linhas);
        });
    }

    if ($filtroStatus.length) {
        $filtroStatus.on('change', carregarEmprestimos);
    }

    if ($formCriar.length) {
        $formCriar.on('submit', function (e) {
            e.preventDefault();
            const dados = $(this).serialize() + '&acao=criar';
            $.post('../php/emprestimos_api.php', dados, function (res) {
                alert(res.msg);
                if (res.ok) {
                    $formCriar[0].reset();
                    carregarEmprestimos();
                }
            }, 'json');
        });
    }

    $tabelaBody.on('click', '.btn-devolver', function () {
        const id = $(this).data('id');
        $.post('../php/emprestimos_api.php', { acao: 'devolver', id: id }, function (res) {
            alert(res.msg);
            if (res.ok) carregarEmprestimos();
        }, 'json');
    });

    $tabelaBody.on('click', '.btn-excluir', function () {
        const id = $(this).data('id');
        if (!confirm('Deseja excluir este empréstimo?')) return;
        $.post('../php/emprestimos_api.php', { acao: 'excluir', id: id }, function (res) {
            alert(res.msg);
            if (res.ok) carregarEmprestimos();
        }, 'json');
    });

    carregarEmprestimos();
});
