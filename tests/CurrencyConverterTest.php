<?php
use PHPUnit\Framework\TestCase;
use App\CurrencyConverter;

class CurrencyConverterTest extends TestCase {
    public function testConversaoSimples() {
        $conversor = new CurrencyConverter();
        // Testando se $100 * 5.50 dá 550.00
        $resultado = $conversor->convert(100, 5.50);
        $this->assertEquals(550.00, $resultado);
    }
    public function testValorNegativoLancaExcecao() {
        $this->expectException(\InvalidArgumentException::class);
        $conversor = new \App\CurrencyConverter();
        
        // Tentando converter um valor negativo (deve dar erro)
        $conversor->convert(-50, 5.50);
    }
}