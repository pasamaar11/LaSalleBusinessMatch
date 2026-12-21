/* ==========================================================
   LA SALLE BUSINESS MATCH 2027 · JAVASCRIPT
   Cinco partes independientes:
     1. Constelación: cables, flotación y brillo al acercar el cursor
     2. Luna: abrir/cerrar el desplegable
     3. Ticker del programa: duplicar tarjetas para el bucle
     4. Estrellas animadas del fondo
     5. Contador hasta la feria
   ========================================================== */

// ¿La persona ha pedido menos movimiento en su sistema? (true/false)
const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

/* ----------------------------------------------------------
   1. CONSTELACIÓN
   ---------------------------------------------------------- */
const escenario = document.getElementById("escenario");
const capaCables = document.getElementById("cables");
const SVG_NS = "http://www.w3.org/2000/svg"; // los elementos SVG se crean con este "espacio de nombres"

// Crea un elemento SVG (line, circle...) con sus atributos y lo mete en la capa de cables
function crearSVG(tipo, atributos, clase) {
    const el = document.createElementNS(SVG_NS, tipo);
    for (const nombre in atributos) el.setAttribute(nombre, atributos[nombre]);
    if (clase) el.setAttribute("class", clase);
    capaCables.appendChild(el);
    return el;
}

// Convertimos cada <a class="nodo"> del HTML en un objeto con sus datos.
// Number(...) pasa el texto de data-x="51" al número 51.
const nodos = Array.from(escenario.querySelectorAll(".nodo")).map((el, i) => ({
    el,                                   // el enlace HTML
    x: Number(el.dataset.x),              // posición de reposo de la etiqueta (%)
    y: Number(el.dataset.y),
    tx: Number(el.dataset.tx),            // punta de la estrella donde se "enchufa" (%)
    ty: Number(el.dataset.ty),
    fase: i * 1.7,                        // cada etiqueta flota desfasada de las demás
    px: 0, py: 0                          // posición actual (la calcula la animación)
}));

// Creamos los cables: uno de cada punta a su etiqueta ("espiga") y uno entre etiquetas vecinas ("anillo")
nodos.forEach((n, i) => {
    const siguiente = nodos[(i + 1) % nodos.length];   // el % hace que la última se una con la primera
    n.anillo = crearSVG("line", {});                   // etiqueta -> etiqueta siguiente
    n.anillo.siguiente = siguiente;
    n.espiga = crearSVG("line", {}, "espiga");         // punta -> etiqueta
    crearSVG("circle", { cx: n.tx, cy: n.ty, r: 0.7 }); // puntito brillante en la punta
});

// Coloca cada etiqueta y estira sus cables. "t" = tiempo en segundos
function colocar(t) {
    nodos.forEach(n => {
        // Pequeño vaivén con seno/coseno: ±1.2 % alrededor de la posición de reposo
        n.px = n.x + Math.sin(t * 0.7 + n.fase) * 1.2;
        n.py = n.y + Math.cos(t * 0.55 + n.fase) * 1.2;
        n.el.style.left = n.px + "%";
        n.el.style.top = n.py + "%";
        // La punta de la estrella no se mueve, solo el extremo de la etiqueta: el cable se estira
        n.espiga.setAttribute("x1", n.tx); n.espiga.setAttribute("y1", n.ty);
        n.espiga.setAttribute("x2", n.px); n.espiga.setAttribute("y2", n.py);
    });
    // Los cables del anillo se actualizan después, cuando ya todas tienen posición nueva
    nodos.forEach(n => {
        n.anillo.setAttribute("x1", n.px); n.anillo.setAttribute("y1", n.py);
        n.anillo.setAttribute("x2", n.anillo.siguiente.px); n.anillo.setAttribute("y2", n.anillo.siguiente.py);
    });
}

// Bucle de animación: requestAnimationFrame se repite ~60 veces por segundo y se pausa solo en pestañas ocultas
function bucle(ms) {
    colocar(ms / 1000);
    requestAnimationFrame(bucle);
}
if (sinMovimiento) colocar(0);          // sin movimiento: se colocan una vez y ya
else requestAnimationFrame(bucle);

// Enciende una sección (o ninguna si n es null): estrella brillante + etiqueta grande + cable amarillo
function activar(n) {
    nodos.forEach(o => {
        o.el.classList.toggle("activo", o === n);
        o.espiga.classList.toggle("activo", o === n);
    });
    escenario.classList.toggle("encendida", n !== null);
}

// "Cuando el cursor se acerca": medimos la distancia del ratón a cada etiqueta
const RADIO = 16; // distancia (en % del escenario) a partir de la cual se considera "cerca". Subidlo para que reaccione antes
escenario.addEventListener("pointermove", e => {
    if (e.pointerType !== "mouse") return;               // en móvil no hay "acercarse"
    const caja = escenario.getBoundingClientRect();      // tamaño y posición del escenario en pantalla
    const mx = (e.clientX - caja.left) / caja.width * 100;  // ratón en % (mismo sistema que data-x)
    const my = (e.clientY - caja.top) / caja.height * 100;
    let cercano = null, mejor = RADIO;
    nodos.forEach(n => {
        const d = Math.hypot(n.px - mx, n.py - my);      // distancia en línea recta
        if (d < mejor) { mejor = d; cercano = n; }       // nos quedamos con la más próxima
    });
    activar(cercano);
});
escenario.addEventListener("pointerleave", () => activar(null)); // el cursor sale: todo se apaga

// Teclado: al tabular a una sección se enciende igual que con el ratón
nodos.forEach(n => {
    n.el.addEventListener("focus", () => activar(n));
    n.el.addEventListener("blur", () => activar(null));
});

// La pista recorre exactamente una vuelta, incluso en pantallas más anchas que el programa.
const pista = document.getElementById('tickerPista');
const originales = Array.from(pista.children);
function ajustarPista() {
    const vuelta = originales.length * (originales[1].offsetLeft - originales[0].offsetLeft);
    if (vuelta <= 0 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const copias = Math.ceil(pista.parentElement.clientWidth / vuelta);
    const cantidad = originales.length * (1 + copias);
    while (pista.children.length > cantidad) pista.lastElementChild.remove();
    while (pista.children.length < cantidad) {
        const copia = originales[pista.children.length % originales.length].cloneNode(true);
        copia.setAttribute('aria-hidden', 'true');
        pista.appendChild(copia);
    }
    pista.style.setProperty('--vuelta', -vuelta + 'px');
}
matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', ajustarPista);
new ResizeObserver(ajustarPista).observe(pista.parentElement);
/* ----------------------------------------------------------
   4. ESTRELLAS ANIMADAS DEL FONDO
   Creamos muchos <span class="astro"> con valores al azar. La animación
   de cada una (titilar, crecer o derivar) la define el CSS según su clase.
   ---------------------------------------------------------- */
const fondo = document.getElementById("fondo");

// Número al azar entre min y max
function azar(min, max) { return min + Math.random() * (max - min); }

// Más pantalla = más estrellas, con un tope de 140 para no gastar batería
const cantidadAstros = Math.min(140, Math.round(window.innerWidth * window.innerHeight / 9000));

for (let i = 0; i < cantidadAstros; i++) {
    const astro = document.createElement("span");
    const sorteo = Math.random();
    // Reparto de tipos: 55 % titilan, 25 % crecen, 20 % se desplazan
    let tipo = "titila";
    if (sorteo > 0.55) tipo = "crece";
    if (sorteo > 0.80) tipo = "deriva";
    astro.className = "astro " + tipo + (Math.random() < 0.2 ? " calida" : "");
    // Variables CSS que lee styles.css (posición, tamaño, duración y retraso)
    astro.style.setProperty("--x", azar(0, 100) + "%");
    astro.style.setProperty("--y", azar(0, 100) + "%");
    astro.style.setProperty("--t", azar(1, 3) + "px");
    astro.style.setProperty("--d", azar(3, 10) + "s");
    astro.style.setProperty("--r", "-" + azar(0, 10) + "s");   // retraso negativo = no empiezan todas a la vez
    fondo.appendChild(astro);
}

/* ----------------------------------------------------------
   5. CONTADOR HASTA LA FERIA
   Fecha: 3 de febrero de 2027 a las 8:30 (hora de España).
   ---------------------------------------------------------- */
// Escribimos la fecha con su zona horaria (+01:00 = hora de invierno en España).
// Así el contador marca lo mismo desde cualquier país, no depende del reloj/zona del visitante.
const fechaFeria = new Date("2027-02-03T08:30:00+01:00");

const elDias = document.getElementById("dias");
const elHoras = document.getElementById("horas");
const elMinutos = document.getElementById("minutos");
const elSegundos = document.getElementById("segundos");
const elContador = document.getElementById("contador");
const elFin = document.getElementById("contador-fin");

// Añade un 0 delante si el número tiene una sola cifra (5 -> "05")
function dosCifras(n) { return String(n).padStart(2, "0"); }

let temporizador; // se declara antes para poder pararlo dentro de la función

function actualizarContador() {
    // Milisegundos que faltan. Se calcula desde cero en CADA tick (no se va restando),
    // así no se desajusta aunque la pestaña estuviera en segundo plano.
    const falta = fechaFeria - new Date();

    // Si ya llegó la hora: ocultamos el contador, mostramos el mensaje y paramos el reloj
    if (falta <= 0) {
        elContador.hidden = true;
        elFin.hidden = false;
        clearInterval(temporizador);
        return;
    }

    // Milisegundos -> días/horas/minutos/segundos.
    // Math.floor redondea hacia abajo y % (resto) deja solo lo que sobra de cada unidad.
    const total = Math.floor(falta / 1000);
    elDias.textContent = dosCifras(Math.floor(total / 86400));        // 86400 s = 1 día
    elHoras.textContent = dosCifras(Math.floor(total / 3600) % 24);
    elMinutos.textContent = dosCifras(Math.floor(total / 60) % 60);
    elSegundos.textContent = dosCifras(total % 60);
}

actualizarContador();                                    // pinta ya, sin esperar 1 s
temporizador = setInterval(actualizarContador, 1000);    // y repite cada segundo
// Al volver a la pestaña, actualiza al instante (los navegadores frenan los timers en pestañas ocultas)
document.addEventListener("visibilitychange", actualizarContador);
