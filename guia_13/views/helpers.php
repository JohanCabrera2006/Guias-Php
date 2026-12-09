<?php
declare(strict_types=1);

// Guía 13: escapar siempre el texto que viene de la base de datos antes de mostrarlo.
function e(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
