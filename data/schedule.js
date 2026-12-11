// Programación de UDPlay 88.1 — según el listado enviado por la radio (dic. 2026).
// days: 0 = Domingo ... 6 = Sábado. Horas en formato 24 h (decimales: 14.5 = 14:30).
// rep: true = repetición. Para cambiar la grilla, editar solo este archivo.
window.UDP_SCHEDULE = [
  // Lunes a viernes
  { days: [1,2,3,4,5], start: 8,  end: 12, name: "Una mañana por descubrir", host: "Alfredo Uncal" },
  { days: [1,2,3,4,5], start: 14, end: 15, name: "La Jungla Radio",           host: "Luciano Mestrovich" },
  { days: [1,2,3,4,5], start: 15, end: 16, name: "En Clave Grote",            host: "Tito Garabal" },

  // Un tiempo que fue hermoso (todos los días)
  { days: [0,1,2,3,4,5,6], start: 12, end: 14, name: "Un tiempo que fue hermoso", host: "Mario Santacruz" },
  { days: [1,2,3,4,5],     start: 20, end: 22, name: "Un tiempo que fue hermoso", host: "Mario Santacruz", rep: true },
  { days: [0,6],           start: 22, end: 24, name: "Un tiempo que fue hermoso", host: "Mario Santacruz" },

  // Fines de semana
  { days: [0],   start: 7,  end: 10,   name: "Con aire de campo", host: "Pablo Retondo" },
  { days: [0,6], start: 14, end: 14.5, name: "Historias Mercedinas Ocultas Jamás Contadas", host: "Osvaldo Principi" },
  { days: [0,6], start: 20, end: 22,   name: "Sonando música creativa", host: "Tito Vallese" },
  { days: [6],   start: 18, end: 20,   name: "UDPlay en concierto", host: "Luciano Mestrovich" },

  // Lunes
  { days: [1], start: 17, end: 19, name: "Mercedes por siempre, mi pueblo", host: "Elizabeth Uncal Basso" },
  { days: [1], start: 19, end: 20, name: "Saberes y opiniones",             host: "Rogelio Zelaya" },
  // Martes
  { days: [2], start: 16, end: 17, name: "Escalera al cielo",     host: "Karina Macías" },
  { days: [2], start: 17, end: 18, name: "Bajofondo Radio Club",  host: "Daniel Mariscal" },
  // Miércoles
  { days: [3], start: 18, end: 20, name: "Más allá", host: "Miguel Rossi" },
  // Miércoles y sábados
  { days: [3,6], start: 16, end: 17, name: "Archivo General de la Emoción", host: "Felipe Pigna" },
  { days: [3,6], start: 17, end: 18, name: "Séptimo Arte",                  host: "Raúl Tejeira" },
  // Jueves
  { days: [4], start: 18, end: 20, name: "Parte de todos", host: "Cristian Krauss y Yasmine Salomón" },
  // Viernes
  { days: [5], start: 18, end: 20, name: "Llegaron los Blues", host: "Hernán Rivero" }
];
