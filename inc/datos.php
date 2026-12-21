<?php
/* ==========================================================
   DATOS FIJOS DE LA FERIA (empresas imaginarias, centros y concursos)
   Aquí se editan los stands y los centros. Las páginas leen estas listas.
   Los votos y los usuarios NO están aquí: están en la base de datos.
   ========================================================== */

// Zonas del plano de la feria (color = clase de color del CSS)
$ZONAS = [
    'a' => ['nombre' => 'Zona A', 'desc' => 'Tecnología y desarrollo', 'color' => 'azul'],
    'b' => ['nombre' => 'Zona B', 'desc' => 'Servicios y consultoría', 'color' => 'lila'],
    'c' => ['nombre' => 'Zona C', 'desc' => 'Industria y energía', 'color' => 'menta'],
    'd' => ['nombre' => 'Zona D', 'desc' => 'Comercio y turismo', 'color' => 'amarillo'],
];

// Zonas geográficas para el filtro de Centros
$REGIONES = ['norte' => 'Norte', 'este' => 'Este', 'centro' => 'Centro', 'sur' => 'Sur', 'islas' => 'Islas'];

// Centros La Salle: clave = identificador usado en los enlaces
$CENTROS = [
    'santander' => ['nombre' => 'La Salle Santander', 'ciudad' => 'Santander', 'comunidad' => 'Cantabria', 'region' => 'norte', 'siglas' => 'SN'],
    'pamplona' => ['nombre' => 'La Salle Pamplona', 'ciudad' => 'Pamplona', 'comunidad' => 'Navarra', 'region' => 'norte', 'siglas' => 'PA'],
    'zaragoza' => ['nombre' => 'La Salle Zaragoza', 'ciudad' => 'Zaragoza', 'comunidad' => 'Aragón', 'region' => 'este', 'siglas' => 'ZA'],
    'barcelona' => ['nombre' => 'La Salle Barcelona', 'ciudad' => 'Barcelona', 'comunidad' => 'Cataluña', 'region' => 'este', 'siglas' => 'BA'],
    'valencia' => ['nombre' => 'La Salle Valencia', 'ciudad' => 'Valencia', 'comunidad' => 'Comunidad Valenciana', 'region' => 'este', 'siglas' => 'VA'],
    'madrid' => ['nombre' => 'La Salle Madrid', 'ciudad' => 'Madrid', 'comunidad' => 'Comunidad de Madrid', 'region' => 'centro', 'siglas' => 'MA'],
    'valladolid' => ['nombre' => 'La Salle Valladolid', 'ciudad' => 'Valladolid', 'comunidad' => 'Castilla y León', 'region' => 'centro', 'siglas' => 'VL'],
    'sevilla' => ['nombre' => 'La Salle Sevilla', 'ciudad' => 'Sevilla', 'comunidad' => 'Andalucía', 'region' => 'sur', 'siglas' => 'SE'],
    'cordoba' => ['nombre' => 'La Salle Córdoba', 'ciudad' => 'Córdoba', 'comunidad' => 'Andalucía', 'region' => 'sur', 'siglas' => 'CO'],
    'cadiz' => ['nombre' => 'La Salle Cádiz', 'ciudad' => 'Cádiz', 'comunidad' => 'Andalucía', 'region' => 'sur', 'siglas' => 'CA'],
    'malaga' => ['nombre' => 'La Salle Málaga', 'ciudad' => 'Málaga', 'comunidad' => 'Andalucía', 'region' => 'sur', 'siglas' => 'MG'],
    'palma' => ['nombre' => 'La Salle Palma', 'ciudad' => 'Palma de Mallorca', 'comunidad' => 'Illes Balears', 'region' => 'islas', 'siglas' => 'PM'],
    'tenerife' => ['nombre' => 'La Salle Tenerife', 'ciudad' => 'Santa Cruz de Tenerife', 'comunidad' => 'Canarias', 'region' => 'islas', 'siglas' => 'TF'],
    'laspalmas' => ['nombre' => 'La Salle Las Palmas', 'ciudad' => 'Las Palmas de Gran Canaria', 'comunidad' => 'Canarias', 'region' => 'islas', 'siglas' => 'LP'],
];

// Stands: clave = número de puesto (A-01...). 'centro' enlaza con $CENTROS
$STANDS = [
    'A-01' => ['nombre' => 'Nubeluz Software', 'sector' => 'Desarrollo en la nube', 'desc' => 'Aplicaciones web y móviles a medida para pymes, con despliegue en la nube.', 'zona' => 'a', 'horario' => 'Mañana y tarde', 'spot' => true, 'centro' => 'zaragoza'],
    'A-02' => ['nombre' => 'Pixelforja Estudio', 'sector' => 'Diseño y videojuegos', 'desc' => 'Estudio de diseño de interfaces y videojuegos educativos.', 'zona' => 'a', 'horario' => 'Mañana', 'spot' => true, 'centro' => 'barcelona'],
    'A-03' => ['nombre' => 'Datamar Analítica', 'sector' => 'Análisis de datos', 'desc' => 'Paneles de control y análisis de datos para tomar mejores decisiones.', 'zona' => 'a', 'horario' => 'Tarde', 'spot' => false, 'centro' => 'valencia'],
    'A-04' => ['nombre' => 'Ciberescudo Seguridad', 'sector' => 'Ciberseguridad', 'desc' => 'Auditorías y formación en seguridad informática para empresas.', 'zona' => 'a', 'horario' => 'Mañana y tarde', 'spot' => false, 'centro' => 'madrid'],
    'B-01' => ['nombre' => 'Brújula Consultores', 'sector' => 'Consultoría para pymes', 'desc' => 'Acompañamiento en estrategia, marketing y puesta en marcha de negocios.', 'zona' => 'b', 'horario' => 'Mañana', 'spot' => true, 'centro' => 'santander'],
    'B-02' => ['nombre' => 'Cuadernia Ediciones', 'sector' => 'Edición y formación', 'desc' => 'Materiales didácticos digitales y cursos en línea.', 'zona' => 'b', 'horario' => 'Tarde', 'spot' => false, 'centro' => 'valladolid'],
    'B-03' => ['nombre' => 'Salus Conecta', 'sector' => 'Salud digital', 'desc' => 'Servicios de citas y seguimiento para centros de salud.', 'zona' => 'b', 'horario' => 'Mañana y tarde', 'spot' => true, 'centro' => 'sevilla'],
    'B-04' => ['nombre' => 'Claraluz Asesores', 'sector' => 'Gestión administrativa', 'desc' => 'Asesoría contable, fiscal y laboral para autónomos.', 'zona' => 'b', 'horario' => 'Mañana', 'spot' => false, 'centro' => 'cordoba'],
    'C-01' => ['nombre' => 'Ecoviva Energía', 'sector' => 'Energías renovables', 'desc' => 'Instalación y mantenimiento de placas solares para hogares y empresas.', 'zona' => 'c', 'horario' => 'Mañana y tarde', 'spot' => true, 'centro' => 'cadiz'],
    'C-02' => ['nombre' => 'Ferrocarga Industrial', 'sector' => 'Mantenimiento industrial', 'desc' => 'Reparación y mantenimiento de maquinaria de producción.', 'zona' => 'c', 'horario' => 'Tarde', 'spot' => false, 'centro' => 'pamplona'],
    'C-03' => ['nombre' => 'Aguamarina Ingeniería', 'sector' => 'Gestión del agua', 'desc' => 'Proyectos de depuración y ahorro de agua para industria y ayuntamientos.', 'zona' => 'c', 'horario' => 'Mañana', 'spot' => false, 'centro' => 'palma'],
    'D-01' => ['nombre' => 'Mirador Viajes', 'sector' => 'Turismo', 'desc' => 'Rutas y escapadas diseñadas por jóvenes guías locales.', 'zona' => 'd', 'horario' => 'Mañana y tarde', 'spot' => true, 'centro' => 'tenerife'],
    'D-02' => ['nombre' => 'Sabores del Sur Catering', 'sector' => 'Hostelería', 'desc' => 'Catering para eventos con producto de cercanía.', 'zona' => 'd', 'horario' => 'Tarde', 'spot' => false, 'centro' => 'malaga'],
    'D-03' => ['nombre' => 'Alisios Comercio', 'sector' => 'Comercio electrónico', 'desc' => 'Tienda en línea de productos artesanos de las islas.', 'zona' => 'd', 'horario' => 'Mañana', 'spot' => true, 'centro' => 'laspalmas'],
];

// Concursos: la clave se guarda en la base de datos al votar
$CONCURSOS = [
    'elevator' => ['num' => '01', 'clase' => 'premio-viral', 'etiqueta_clase' => 'etiqueta etiqueta-viral', 'etiqueta' => 'Viralidad', 'titulo' => 'Mejor Elevator Pitch Comercial', 'detalle' => 'Premio a la Viralidad · Sujeto a métricas de impacto', 'desc' => 'Vídeo de presentación ágil, directo y persuasivo donde la empresa expone su propuesta de valor diferencial y capta clientes o socios para la jornada de la feria.', 'chips' => ['#impacto', '#propuestadevalor', '#persuasión']],
    'behind' => ['num' => '02', 'clase' => 'premio-lila', 'etiqueta_clase' => 'etiqueta', 'etiqueta' => 'Jurado', 'titulo' => 'Mejor “Behind the Scenes”', 'detalle' => 'Detrás de las cámaras · Evaluado por jurado', 'desc' => 'Pieza creativa y natural que refleje el trabajo en equipo, la organización interna, el ambiente de trabajo y los preparativos del aula antes del evento.', 'chips' => ['#equipo', '#naturalidad', '#preparativos']],
    'spot' => ['num' => '03', 'clase' => 'premio-menta', 'etiqueta_clase' => 'etiqueta', 'etiqueta' => 'Jurado', 'titulo' => 'Mejor Spot Comercial', 'detalle' => 'Evaluado por jurado', 'desc' => 'Anuncio publicitario en vídeo enfocado a promocionar de manera profesional un producto o servicio estrella del catálogo comercial de la empresa.', 'chips' => ['#publicidad', '#producto', '#profesionalidad']],
    'socio' => ['num' => '04', 'clase' => 'premio-amarillo', 'etiqueta_clase' => 'etiqueta', 'etiqueta' => 'Jurado', 'titulo' => '“Recomienda a tu socio”', 'detalle' => 'Evaluado por jurado', 'desc' => 'Vídeo de cooperación empresarial donde una empresa simulada recomienda los servicios o productos de una empresa participante de otro centro La Salle.', 'chips' => ['#cooperación', '#LaSalle', '#recomendación']],
];

// Iniciales de un nombre ("Nubeluz Software" -> "NS")
function iniciales($nombre)
{
    preg_match_all('/(?:^|\s)(\S)/u', trim($nombre), $partes);
    return strtoupper(implode('', array_slice($partes[1], 0, 2)));
}