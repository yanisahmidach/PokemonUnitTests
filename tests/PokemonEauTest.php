<?php

namespace Mounir\PokemonTest\tests;

use Mounir\PokemonTest\model\Pokemon;
use Mounir\PokemonTest\model\PokemonEau;
use Mounir\PokemonTest\model\PokemonFeu;
use Mounir\PokemonTest\model\PokemonPlante;
use PHPUnit\Framework\TestCase;

class PokemonEauTest extends TestCase
{
    private PokemonEau $carapuce;

    protected function setUp(): void
    {
        $this->carapuce = new PokemonEau("Carapuce", 100, 20);
    }

    public function testHeritage(): void
    {
        $this->assertInstanceOf(Pokemon::class, $this->carapuce);
    }

    public function testEauContreFeu(): void
    {
        $salameche = new PokemonFeu("Salameche", 100, 15);
        $this->carapuce->attaquer($salameche);
        $this->assertSame(60, $salameche->getHp());
    }

    public function testEauContrePlante(): void
    {
        $bulbizarre = new PokemonPlante("Bulbizarre", 100, 15);
        $this->carapuce->attaquer($bulbizarre);
        $this->assertSame(90, $bulbizarre->getHp());
    }

    public function testEauContreNormal(): void
    {
        $rondoudou = new Pokemon("Rondoudou", 100, 10);
        $this->carapuce->attaquer($rondoudou);
        $this->assertSame(80, $rondoudou->getHp());
    }
}
