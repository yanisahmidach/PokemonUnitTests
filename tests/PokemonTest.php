<?php

namespace Mounir\PokemonTest\tests;

use Mounir\PokemonTest\model\Pokemon;
use PHPUnit\Framework\TestCase;

class PokemonTest extends TestCase
{
    private Pokemon $pikachu;

    protected function setUp(): void
    {
        $this->pikachu = new Pokemon("Pikachu", 100, 20);
    }

    public function testGetters(): void
    {
        $this->assertSame("Pikachu", $this->pikachu->getNom());
        $this->assertSame(100, $this->pikachu->getHp());
        $this->assertSame(20, $this->pikachu->getAtk());
    }

    public function testIsDead(): void
    {
        $this->assertFalse($this->pikachu->isDead());
        $this->pikachu->setHp(0);
        $this->assertTrue($this->pikachu->isDead());
    }

    public function testAttaquer(): void
    {
        $cible = new Pokemon("Rondoudou", 100, 10);
        $this->pikachu->attaquer($cible);
        $this->assertSame(80, $cible->getHp());
    }

    public function testHpNeDescendPasEnDessousDeZero(): void
    {
        $cible = new Pokemon("Rondoudou", 10, 10);
        $this->pikachu->attaquer($cible);
        $this->assertSame(0, $cible->getHp());
        $this->assertTrue($cible->isDead());
    }

    public function testToString(): void
    {
        $this->assertSame("nom : Pikachu atk : 20 hp : 100", (string) $this->pikachu);
    }
}
