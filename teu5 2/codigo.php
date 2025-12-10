<?php

/**
 * Calcula la velocidad orbital media de un cuerpo (ej. la Tierra) alrededor de otro (ej. el Sol).
 * @return float La velocidad en metros por segundo (m/s).
 */
function calcula_velocidad() {
    // 1. Datos de entrada
    // Distancia media Sol-Tierra (R) en metros: 1.5 x 10^11 m (1 Unidad Astronómica)
    $radio = 1.5e11; 
    // Periodo orbital (T) en días: 365.25 días
    $periodo_dias = 365.25; 

    // 2. Conversión del Periodo (T) a segundos
    // 1 día = 24 horas * 60 minutos * 60 segundos = 86400 segundos
    $periodo_segundos = $periodo_dias * 24 * 60 * 60; 

    // 3. Cálculo del Perímetro de la órbita (Distancia = 2 * pi * R)
    // En PHP, la constante pi se accede con M_PI
    $distancia = 2 * M_PI * $radio;

    // 4. Cálculo de la Velocidad Tangencial (V = Distancia / Tiempo)
    // Velocidad en m/s
    $velocidad = $distancia / $periodo_segundos; 

    // Devolvemos el resultado
    return $velocidad;
}

// --- Ejemplo de uso y muestra de resultado ---

$velocidad_tierra = calcula_velocidad();

// 5. Mostrar el Resultado 
// Usamos number_format para formatear a 2 decimales, similar a toFixed(2) en JS
echo "La velocidad orbital media de la Tierra es: **" . number_format($velocidad_tierra, 2) . " m/s**";
// El valor debe ser aproximadamente 29800 m/s (o 29.8 km/s)

?>