<?php
header('Content-Type: application/json; charset=utf-8');

$paises = [
    [
        "nombre" => "Argentina",
        "capital" => "Buenos Aires",
        "poblacion" => 45773864,
        "idioma_oficial" => "Español",
        "moneda" => "Peso argentino"
    ],
    [
        "nombre" => "Brasil",
        "capital" => "Brasilia",
        "poblacion" => 214326223,
        "idioma_oficial" => "Portugués",
        "moneda" => "Real brasileño"
    ],
    [
        "nombre" => "Chile",
        "capital" => "Santiago",
        "poblacion" => 19603733,
        "idioma_oficial" => "Español",
        "moneda" => "Peso chileno"
    ],
    [
        "nombre" => "Colombia",
        "capital" => "Bogotá",
        "poblacion" => 51874024,
        "idioma_oficial" => "Español",
        "moneda" => "Peso colombiano"
    ],
    [
        "nombre" => "México",
        "capital" => "Ciudad de México",
        "poblacion" => 126705138,
        "idioma_oficial" => "Español",
        "moneda" => "Peso mexicano"
    ],
    [
        "nombre" => "Perú",
        "capital" => "Lima",
        "poblacion" => 34124852,
        "idioma_oficial" => "Español, Quechua, Aymara",
        "moneda" => "Sol peruano"
    ],
    [
        "nombre" => "Uruguay",
        "capital" => "Montevideo",
        "poblacion" => 3426260,
        "idioma_oficial" => "Español",
        "moneda" => "Peso uruguayo"
    ],
    [
        "nombre" => "Paraguay",
        "capital" => "Asunción",
        "poblacion" => 7152703,
        "idioma_oficial" => "Español, Guaraní",
        "moneda" => "Guaraní paraguayo"
    ],
    [
        "nombre" => "Bolivia",
        "capital" => "La Paz / Sucre",
        "poblacion" => 12388571,
        "idioma_oficial" => "Español, Quechua, Aymara, Guaraní y otros",
        "moneda" => "Boliviano"
    ],
    [
        "nombre" => "Ecuador",
        "capital" => "Quito",
        "poblacion" => 18269484,
        "idioma_oficial" => "Español, Kichwa, Shuar",
        "moneda" => "Dólar estadounidense"
    ]
];

echo json_encode($paises, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
