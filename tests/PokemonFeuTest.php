<?php

namespace Mounir\PokemonTest\tests;

use Mounir\PokemonTest\model\Pokemon;
use Mounir\PokemonTest\model\PokemonEau;
use Mounir\PokemonTest\model\PokemonFeu;
use Mounir\PokemonTest\model\PokemonPlante;
use PHPUnit\Framework\TestCase;

class PokemonFeuTest extends TestCase
{
    private PokemonFeu $salameche;

    protected function setUp(): void
    {
        $this->salameche = new PokemonFeu("Salameche", 100, 20);
    }

    public function testHeritage(): void
    {
        $this->assertInstanceOf(Pokemon::class, $this->salameche);
    }

    public function testFeuContrePlante(): void
    {
        $bulbizarre = new PokemonPlante("Bulbizarre", 100, 15);
        $this->salameche->attaquer($bulbizarre);
        $this->assertSame(60, $bulbizarre->getHp());
    }

    public function testFeuContreEau(): void
    {
        $carapuce = new PokemonEau("Carapuce", 100, 15);
        $this->salameche->attaquer($carapuce);
        $this->assertSame(90, $carapuce->getHp());
    }

    public function testFeuContreNormal(): void
    {
        $rondoudou = new Pokemon("Rondoudou", 100, 10);
        $this->salameche->attaquer($rondoudou);
        $this->assertSame(80, $rondoudou->getHp());
    }
}
