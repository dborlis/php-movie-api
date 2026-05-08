<?php

class MovieDTO
{
    // По хорошему надо сделать так:
    // public readonly string $id;
    // но у меня PHP 7.4 поэтому пока слово readonly не доступно. Добавлено в PHP версии 8.1. 

    public string $id;
    public string $title;
    public string $year;
    public ?string $poster;

    public function __construct(array $data)
    {
        $this->id = $data['imdbID'] ?? '';
        $this->title = $data['Title'] ?? '';
        $this->year = $data['Year'] ?? '';
        $this->poster = $data['Poster'] !== 'N/A' ? $data['Poster'] : null;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
