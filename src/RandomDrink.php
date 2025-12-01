<?php

namespace Nschernthaner\Drinks;

class RandomDrink
{
private $drinks = ['Wasser', 'Saft'];

public function getDrink(): string{
    return $this->drinks[array_rand($this->drinks)];
}
}