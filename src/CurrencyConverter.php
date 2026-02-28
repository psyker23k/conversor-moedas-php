<?php
namespace App;

class CurrencyConverter {
    // Esta função recebe um valor e uma taxa (ex: 5.20 para o dólar)
    public function convert(float $amount, float $rate): float {
        if ($amount < 0) {
            throw new \InvalidArgumentException("Valor não pode ser negativo");
        }
        return round($amount * $rate, 2);
    }
}

?>