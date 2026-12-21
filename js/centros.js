(() => {
    const tarjetas = [...document.querySelectorAll('.centro')];
    const pines = [...document.querySelectorAll('.pin')];
    const atlas = document.querySelector('.atlas');
    const directorio = document.querySelector('#directorio');
    const filas = [...directorio.querySelectorAll('.fila-centro')];
    const buscar = document.querySelector('#buscar-centro');
    const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g,'').trim().toLowerCase();
    let seleccionado = '';
    function actualizarLista() {
        const texto = normalizar(buscar.value);
        let total = 0;
        for (const fila of filas) {
            fila.hidden = (zona() !== 'todos' && fila.dataset.zona !== zona()) || !normalizar(fila.textContent).includes(texto);
            if (!fila.hidden) total++;
        }
        document.querySelector('#cuenta-centros').textContent = total + (total === 1 ? ' centro' : ' centros');
        document.querySelector('#sin-centros').hidden = total !== 0;
    }
    const mapa = document.querySelector('#ver-mapa');
    const lista = document.querySelector('#ver-lista');
    const zona = () => document.querySelector('input[name="zona"]:checked').id.slice(2);
    const slug = ficha => ficha.id.slice(7);
    function seleccionar(id) {
        const ficha = document.getElementById('centro-' + id);
        if (!ficha) return;
        tarjetas.forEach(t => { t.hidden = t !== ficha; });
        seleccionado = id;
        pines.forEach(pin => pin.setAttribute('aria-pressed', String(pin.dataset.centro === id)));
    }
    function filtrar() {
        const disponibles = tarjetas.filter(t => zona() === 'todos' || t.dataset.zona === zona()).map(slug);
        for (const pin of pines) pin.hidden = !disponibles.includes(pin.dataset.centro);
        actualizarLista();
        seleccionar(disponibles.includes(seleccionado) ? seleccionado : disponibles[0]);
    }
    function vista(esMapa) {
        mapa.setAttribute('aria-pressed', String(esMapa));
        lista.setAttribute('aria-pressed', String(!esMapa));
        atlas.hidden = !esMapa;
        directorio.hidden = esMapa;
        atlas.parentElement.hidden = !esMapa;
    }
    function desdeAncla() {
        const ficha = tarjetas.find(t => '#' + t.id === location.hash);
        if (ficha) {
            document.querySelector('#f-todos').checked = true;
            filtrar();
            seleccionar(slug(ficha));
        }
    }
    document.querySelector('.vistas-mapa').hidden = false;
    document.querySelector('.rejilla').setAttribute('aria-live', 'polite');
    mapa.onclick = () => vista(true);
    lista.onclick = () => vista(false);
    buscar.addEventListener('input',actualizarLista);
    filas.forEach(fila => fila.addEventListener('toggle', () => {
        if (!fila.open) return;
        seleccionar(fila.dataset.centro);
        filas.forEach(otra => { if (otra !== fila) otra.open = false; });
    }));
    pines.forEach(pin => pin.onclick = () => {
        seleccionar(pin.dataset.centro);
        const ficha = document.getElementById("centro-" + pin.dataset.centro);
        if (matchMedia("(max-width:720px)").matches && ficha.getBoundingClientRect().bottom > innerHeight) ficha.scrollIntoView({block:"nearest"});
    });
    document.querySelector('.filtros').addEventListener('change', filtrar);
    window.addEventListener('hashchange', desdeAncla);
    filtrar();
    desdeAncla();
    vista(true);
})();
