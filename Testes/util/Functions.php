<?php
namespace Testes\util;
class Functions{
    static function preparaTexto(string $texto): string {
        return trim(htmlentities($texto));
    }
}
