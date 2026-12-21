function activarZonaDelDestino() {
    const ficha = document.getElementById(location.hash.slice(1));
    if (!ficha || !ficha.classList.contains('stand')) return;
    const boton = document.getElementById('f-' + ficha.dataset.zona);
    if (!boton.checked) {
        boton.checked = true;
        ficha.scrollIntoView({block:'start'});
    }
}
window.addEventListener('hashchange', activarZonaDelDestino);
activarZonaDelDestino();
