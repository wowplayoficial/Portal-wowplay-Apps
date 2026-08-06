import './bootstrap';

document.querySelectorAll('[data-carrossel-trilho]').forEach((trilho) => {
    const secao = trilho.closest('section');
    const anterior = secao?.querySelector('[data-carrossel-ant]');
    const proximo = secao?.querySelector('[data-carrossel-prox]');

    anterior?.addEventListener('click', () => {
        trilho.scrollBy({ left: -trilho.clientWidth * 0.8, behavior: 'smooth' });
    });

    proximo?.addEventListener('click', () => {
        trilho.scrollBy({ left: trilho.clientWidth * 0.8, behavior: 'smooth' });
    });
});
