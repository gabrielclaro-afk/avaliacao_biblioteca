<?php

declare(strict_types=1);

function statusDisponibilidade(int $quantidade): string
{
    return $quantidade > 0 ? 'Disponível' : 'Indisponível';
}


?>