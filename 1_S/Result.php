<?php
declare(strict_types=1);

require_once 'Athlete.php';

class Result
{
    public function __construct(
        private Athlete $athlete,
        private string $medal
    ) {}

    public function __toString(): string
    {
        return "- {$this->athlete} won {$this->medal}";
    }
}