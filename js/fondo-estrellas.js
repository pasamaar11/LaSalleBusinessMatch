/* ==========================================================
   ESTRELLAS ANIMADAS DEL FONDO (página de Concursos)
   Es el mismo sistema que usa la pantalla de inicio en js/main.js (parte 4).
   Crea muchos <span class="astro"> con valores al azar; la animación
   de cada una (titilar, crecer o derivar) la define css/concursos.css.
   ========================================================== */

const fondo = document.getElementById("fondo");   // capa vacía del HTML donde se meten las estrellas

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
    astro.className = "astro " + tipo + (Math.random() < 0.2 ? " calida" : "");  // el 20 % son amarillentas
    // Variables CSS que lee concursos.css (posición, tamaño, duración y retraso)
    astro.style.setProperty("--x", azar(0, 100) + "%");
    astro.style.setProperty("--y", azar(0, 100) + "%");
    astro.style.setProperty("--t", azar(1, 3) + "px");
    astro.style.setProperty("--d", azar(3, 10) + "s");
    astro.style.setProperty("--r", "-" + azar(0, 10) + "s");   // retraso negativo = no empiezan todas a la vez
    fondo.appendChild(astro);
}
