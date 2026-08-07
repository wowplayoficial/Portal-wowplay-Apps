import './bootstrap';

/*
 * Fluxo de download (FSD seção 12): alterna os métodos de download exibidos
 * conforme a plataforma escolhida na página de detalhes. Sem JavaScript, todos
 * os painéis permanecem visíveis (fallback funcional).
 */
document.querySelectorAll('[data-baixar-grupos]').forEach((grupo) => {
    const radios = grupo.querySelectorAll('[data-baixar-plataforma]');
    const paineis = grupo.querySelectorAll('[data-baixar-painel]');

    const atualizar = (valor) => {
        paineis.forEach((painel) => {
            painel.hidden = painel.dataset.baixarPainel !== valor;
        });
    };

    const selecionado = grupo.querySelector('[data-baixar-plataforma]:checked');
    if (selecionado) {
        atualizar(selecionado.value);
    }

    radios.forEach((radio) => {
        radio.addEventListener('change', () => atualizar(radio.value));
    });
});

/*
 * Reordenação de links de download (admin): arrastar e soltar linhas da
 * tabela pela alça, persistindo a nova ordem via requisição POST. Usa
 * pointer events (funciona em todos os navegadores e no toque). Sem
 * JavaScript, a tabela continua funcional (apenas sem o arrastar).
 */
document.querySelectorAll('[data-reordenar-url]').forEach((tabela) => {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const linhas = () => Array.from(tabela.querySelectorAll('tr[data-link-id]'));

    let arrastada = null;

    const salvarOrdem = () => {
        const ordem = linhas().map((linha) => parseInt(linha.dataset.linkId, 10));

        fetch(tabela.dataset.reordenarUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ ordem }),
        }).catch(() => {
            window.location.reload();
        });
    };

    const moverPara = (alvo) => {
        if (!alvo || alvo === arrastada) {
            return;
        }

        const caixa = alvo.getBoundingClientRect();
        const apos = arrastada.getBoundingClientRect().top > caixa.top + caixa.height / 2;

        if (apos) {
            alvo.after(arrastada);
        } else {
            alvo.before(arrastada);
        }
    };

    const aoMover = (evento) => {
        evento.preventDefault();

        if (arrastada) {
            arrastada.style.opacity = '0.4';
        }

        const elemento = document.elementFromPoint(evento.clientX, evento.clientY);
        const alvo = elemento?.closest?.('tr[data-link-id]');
        moverPara(alvo);
    };

    const aoSoltar = () => {
        if (arrastada) {
            arrastada.style.opacity = '';
        }

        arrastada = null;

        document.removeEventListener('pointermove', aoMover);
        document.removeEventListener('pointerup', aoSoltar);

        salvarOrdem();
    };

    tabela.querySelectorAll('[data-link-handle]').forEach((alca) => {
        alca.addEventListener('pointerdown', (evento) => {
            evento.preventDefault();

            const linha = alca.closest('tr[data-link-id]');
            if (!linha) {
                return;
            }

            arrastada = linha;

            try {
                linha.setPointerCapture(evento.pointerId);
            } catch {
                /* sem captura, os listeners globais continuam funcionando */
            }

            document.addEventListener('pointermove', aoMover);
            document.addEventListener('pointerup', aoSoltar);
        });
    });
});
