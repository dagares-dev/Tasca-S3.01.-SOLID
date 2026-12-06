<?php
declare(strict_types=1);

require_once 'Event.php';

class OlympicGames
{
    private array $events = [];

    public function addEvent(Event $event): void
    {
        $this->events[] = $event;
    }

    public function describe(): string
    {
        $lines = ["Olympic Games Results:"];
        foreach ($this->events as $event) {
            $lines[] = $event->describe();
        }
        return implode("\n", $lines) . "\n";
    }
}