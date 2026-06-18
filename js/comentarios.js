const comentarios = document.querySelectorAll('.comentario');
const dotsContainer = document.querySelector('.dots');
let atual = 0;
let intervalo;

function criarDots() {
    if (!dotsContainer) return;
    comentarios.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.className = 'dot';
        dot.setAttribute('aria-label', `Depoimento ${i + 1}`);
        dot.addEventListener('click', () => {
            mostrarComentario(i);
            reiniciarIntervalo();
        });
        dotsContainer.appendChild(dot);
    });
}

function mostrarComentario(index) {
    const dots = document.querySelectorAll('.dot');
    comentarios.forEach(c => c.classList.remove('ativo'));
    dots.forEach(d => d.classList.remove('ativo'));
    comentarios[index].classList.add('ativo');
    if (dots[index]) dots[index].classList.add('ativo');
    atual = index;
}

function reiniciarIntervalo() {
    clearInterval(intervalo);
    intervalo = setInterval(() => {
        mostrarComentario((atual + 1) % comentarios.length);
    }, 5000);
}

criarDots();
mostrarComentario(0);
reiniciarIntervalo();
