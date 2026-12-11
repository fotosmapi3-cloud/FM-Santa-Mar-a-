// Grilla "Programación 2026" transcripta de la imagen publicada en udplay.com.ar/programacion/
// days: 0 = Domingo ... 6 = Sábado. Horas en formato 24 h (decimales: 7.5 = 7:30).
// PENDIENTE: confirmar con la radio que la transcripción es correcta.
window.UDP_SCHEDULE = [
  // Domingo
  { days: [0], start: 7,  end: 10, name: "Con aire de campo",          host: "Pablo Retondo", note: "7:30 a 10" },
  { days: [0], start: 14, end: 15, name: "Historias Mercedinas Ocultas", host: "Osvaldo Principi" },
  { days: [0, 6], start: 20, end: 22, name: "Sonando música creativa", host: "Tito Vallese" },
  { days: [0, 6], start: 22, end: 24, name: "Un tiempo que fue hermoso", host: "Mario Alejandro Santa Cruz" },

  // Lunes a viernes
  { days: [1,2,3,4,5], start: 8,  end: 10, name: "Una mañana x descubrir", host: "Alfredo Uncal" },
  { days: [1,2,3,4,5], start: 10, end: 12, name: "Por el buen camino",     host: "Fernando Pachiani", note: "Incluye El Pase (10:00 a 10:30)" },
  { days: [1,2,3,4,5,6], start: 12, end: 14, name: "Un tiempo que fue hermoso", host: "Mario Alejandro Santa Cruz" },
  { days: [1,2,3,4,5], start: 14, end: 15, name: "La Jungla Radio",         host: "Luciano Mestrovich" },
  { days: [1,2,3,4,5], start: 15, end: 16, name: "En Clave Grote",          host: "Tito Garabal" },
  { days: [1,2,3,4,5], start: 20, end: 22, name: "Un tiempo que fue hermoso", host: "Mario Alejandro Santa Cruz", rep: true },

  // Lunes
  { days: [1], start: 17, end: 19, name: "Mercedes x siempre, mi pueblo", host: "Elizabeth Uncal Basso" },
  { days: [1], start: 19, end: 20, name: "Saberes y opiniones",           host: "Rogelio Zelaya" },
  // Martes
  { days: [2], start: 16, end: 17, name: "Escalera al cielo",    host: "Karina Macías" },
  { days: [2], start: 17, end: 18, name: "Bajo Fondo Radio Club", host: "Daniel Mariscal" },
  { days: [2], start: 18, end: 20, name: "Habrá señales",         host: "C. Burone y M. Carrasco" },
  // Miércoles
  { days: [3], start: 16, end: 17, name: "Archivo General de la Emoción", host: "Felipe Pigna" },
  { days: [3], start: 17, end: 18, name: "Séptimo Arte",          host: "Raúl Tejeiro" },
  { days: [3], start: 18, end: 20, name: "Más allá",              host: "Miguel Rossi" },
  // Jueves
  { days: [4], start: 18, end: 20, name: "Parte de todos",        host: "C. Krauss y Y. Salomón" },
  // Viernes
  { days: [5], start: 18, end: 20, name: "Llegaron los Blues",    host: "Hernán Rivero" },

  // Sábado
  { days: [6], start: 10, end: 12, name: "Habrá señales",         host: "C. Burone y M. Carrasco", rep: true },
  { days: [6], start: 14, end: 15, name: "Historias Mercedinas Ocultas", host: "Osvaldo Principi" },
  { days: [6], start: 16, end: 17, name: "Archivo General de la Emoción", host: "Felipe Pigna" },
  { days: [6], start: 17, end: 18, name: "Séptimo Arte",          host: "Raúl Tejeiro" },
  { days: [6], start: 18, end: 20, name: "UDPlay en concierto",   host: "Lucho Mestrovich" }
];
