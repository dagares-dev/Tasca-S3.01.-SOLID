<?php
declare(strict_types=1);

class Athlete
{
    public function __construct(
        private string $name,
        private string $country
    ) {}

    public function __toString(): string
    {
        return "{$this->name} from {$this->country}";
    }
}