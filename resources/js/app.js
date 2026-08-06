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
