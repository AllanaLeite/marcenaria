// Rolagem suave até a seção de orçamento
document.getElementById('botao-orcamento').addEventListener('click', () => {
    document.getElementById('orcamento').scrollIntoView({ behavior: 'smooth' });
});

// Formulário de orçamento - exibe alerta no envio
document.getElementById('form-orcamento').addEventListener('submit', function (e) {
    e.preventDefault();
    alert("Orçamento enviado com sucesso!");
});

// Carrossel de comentários automático
const carrossel = document.querySelector('.carrossel-comentarios');

if (carrossel) {
    let scrollAmount = 0;
    const scrollStep = 320; // largura de cada comentário + gap

    setInterval(() => {
        if (scrollAmount >= carrossel.scrollWidth - carrossel.clientWidth) {
            scrollAmount = 0;
        } else {
            scrollAmount += scrollStep;
        }

        carrossel.scrollTo({
            left: scrollAmount,
            behavior: 'smooth'
        });
    }, 4000); // muda a cada 4 segundos
}

