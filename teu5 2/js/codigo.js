function calcula_velocidad(){
    // 1. Datos de entrada
    var radio = 1.5e11; // Distancia media Sol-Tierra (R) en metros
    var periodo_dias = 365.25; // Periodo (T) en días

    // 2. Conversión del Periodo (T) a segundos
    // 1 día = 24 horas * 60 minutos * 60 segundos = 86400 segundos
    var periodo_segundos = periodo_dias * 24 * 60 * 60; // 31557600 segundos

    // 3. Cálculo del Perímetro de la órbita (Distancia = 2 * pi * R)
    var distancia = 2 * Math.PI * radio;

    // 4. Cálculo de la Velocidad Tangencial (V = Distancia / Tiempo)
    var velocidad = distancia / periodo_segundos; // Velocidad en m/s

    // 5. Mostrar el Resultado en el HTML
    var d = document.getElementById("resultadoA");
    d.innerHTML = velocidad.toFixed(2) + ' m/s'; // Usamos toFixed(2) para redondear a 2 decimales
}