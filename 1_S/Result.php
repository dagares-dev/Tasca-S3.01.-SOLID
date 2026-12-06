<?php
declare(strict_types=1);

require_once 'Athlete.php';

class Result
{
    public function __construct(
        private Athlete $athlete,
        private string $medal
    ) {}

    public function describe(): string
    {
        return "- {$this->athlete->describe()} won {$this->medal}";
    }
}