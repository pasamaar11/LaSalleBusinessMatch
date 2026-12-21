(() => {
    const boton = document.querySelector('#lunaBoton');
    const panel = document.querySelector('#lunaPanel');
    function abrir(abierto) {
        panel.hidden = !abierto;
        boton.setAttribute('aria-expanded', String(abierto));
    }
    boton.onclick = () => abrir(panel.hidden);
    document.addEventListener('pointerdown', e => {
        if (!e.target.closest('.luna-menu')) abrir(false);
    });
    document.addEventListener('focusin', e => {
        if (!e.target.closest('.luna-menu')) abrir(false);
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !panel.hidden) { abrir(false); boton.focus(); }
    });
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
    const animar = matchMedia('(any-pointer:fine) and (prefers-reduced-motion:no-preference)');
    let ultimo = 0, fin;
    function efecto(clase, x, y) {
        const pieza = document.createElement('i');
        pieza.className = 'efecto-cohete ' + clase;
        pieza.setAttribute('aria-hidden','true');
        pieza.style.left = x + 'px';
        pieza.style.top = y + 'px';
        document.body.append(pieza);
        setTimeout(() => pieza.remove(), 480);
    }
    document.addEventListener('pointermove', e => {
        if (e.pointerType !== 'mouse' || !animar.matches || performance.now()-ultimo<28) return;
        ultimo = performance.now();
        efecto('llama',e.clientX+15,e.clientY+18);
    }, {passive:true});
    document.addEventListener('pointerdown', e => {
        if (e.pointerType !== 'mouse' || !animar.matches || e.button !== 0) return;
        efecto('capsula',e.clientX-6,e.clientY-4);
        efecto('motor',e.clientX-6,e.clientY-4);
        document.documentElement.classList.add('separacion');
        clearTimeout(fin);
        fin = setTimeout(() => document.documentElement.classList.remove('separacion'),250);
    });
})();

const avisoFeria = document.querySelector('.aviso-feria');
if (avisoFeria) avisoFeria.querySelector('button').onclick = () => avisoFeria.remove();
