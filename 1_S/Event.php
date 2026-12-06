<?php
declare(strict_types=1);

require_once 'Result.php';

class Event
{
    private array $results = [];

    public function __construct(
        private string $name,
        private string $date
    ) {}

    public function addResult(Result $result): void
    {
        $this->results[] = $result;
    }

    public function describe(): string
    {
        $lines = ["Event: {$this->name} on {$this->date}"];
        foreach ($this->results as $result) {
            $lines[] = $result->describe();
        }
        return implode("\n", $lines);
    }
}