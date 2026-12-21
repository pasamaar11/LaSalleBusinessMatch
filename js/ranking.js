const clasificados = JSON.parse(document.getElementById('clasificados').textContent);
const empresa = document.getElementById('empresa');
const resultados = document.getElementById('resultados');
function normalizar(texto) {
    return texto.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}
const botonesCiudad = document.querySelectorAll('[data-siglas]');
function buscar() {
    const texto = normalizar(empresa.value);
    const siglaExacta = clasificados.some(fila => normalizar(fila.siglas) === texto);
    botonesCiudad.forEach(boton => boton.setAttribute('aria-pressed', String(normalizar(boton.dataset.siglas) === texto)));
    resultados.replaceChildren();
    if (!texto) return;
    clasificados.forEach((fila, i) => {
        if (siglaExacta ? normalizar(fila.siglas) !== texto :
            !normalizar([fila.nombre, fila.ciudad, fila.id, fila.siglas].join(' ')).includes(texto)) return;
        const linea = document.createElement('p');
        const puesto = document.createElement('b');
        puesto.textContent = fila.votos > 0 ? (i + 1) + '.º' : 'Sin puesto';
        linea.append(puesto, fila.siglas + ' · ' + fila.id + ' · ' + fila.votos + (fila.votos === 1 ? ' voto' : ' votos'));
        resultados.append(linea);
    });
    if (!resultados.children.length) resultados.textContent = 'Ninguna empresa coincide con tu búsqueda.';
}
empresa.addEventListener('input', buscar);
botonesCiudad.forEach(boton => boton.addEventListener('click', () => {
    empresa.value = boton.getAttribute('aria-pressed') === 'true' ? '' : boton.dataset.siglas;
    buscar();
}));

// Dos explosiones de color a los lados del podio.
{
    const capa = document.querySelector('.confeti');
    for (let i = 0; i < 64; i++) {
        const papel = document.createElement('i');
        const derecha = i % 2 === 1;
        const angulo = Math.random() * Math.PI * 2;
        const radio = 55 + Math.random() * 145;
        papel.style.left = derecha ? '82%' : '18%';
        papel.style.top = derecha ? '34%' : '47%';
        papel.style.setProperty('--x', Math.cos(angulo) * radio + 'px');
        papel.style.setProperty('--y', Math.sin(angulo) * radio + 'px');
        papel.style.setProperty('--tono', ['#ffda63','#a298ff','#69f2e4','#ff83ba'][i % 4]);
        papel.style.animationDelay = (derecha ? 0.8 : 0.2) + 's';
        capa.append(papel);
    }
}
