<?php

namespace Mounir\PokemonTest\tests;

use Mounir\PokemonTest\model\Pokemon;
use Mounir\PokemonTest\model\PokemonEau;
use Mounir\PokemonTest\model\PokemonFeu;
use Mounir\PokemonTest\model\PokemonPlante;
use PHPUnit\Framework\TestCase;

class PokemonPlanteTest extends TestCase
{
    private PokemonPlante $bulbizarre;

    protected function setUp(): void
    {
        $this->bulbizarre = new PokemonPlante("Bulbizarre", 100, 20);
    }

    public function testHeritage(): void
    {
        $this->assertInstanceOf(Pokemon::class, $this->bulbizarre);
    }

    public function testPlanteContreEau(): void
    {
        $carapuce = new PokemonEau("Carapuce", 100, 15);
        $this->bulbizarre->attaquer($carapuce);
        $this->assertSame(60, $carapuce->getHp());
    }

    public function testPlanteContreFeu(): void
    {
        $salameche = new PokemonFeu("Salameche", 100, 15);
        $this->bulbizarre->attaquer($salameche);
        $this->assertSame(90, $salameche->getHp());
    }

    public function testPlanteContreNormal(): void
    {
        $rondoudou = new Pokemon("Rondoudou", 100, 10);
        $this->bulbizarre->attaquer($rondoudou);
        $this->assertSame(80, $rondoudou->getHp());
    }
}
