<?php

declare(strict_types=1);

namespace Guestbook;

final class Book
{
    public function __construct(private readonly string $file)
    {
    }

    /** @return list<array{name: string, text: string, date: string}> */
    public function all(): array
    {
        if (!is_file($this->file)) {
            return [];
        }
        return array_reverse(json_decode((string) file_get_contents($this->file), true) ?: []);
    }

    // FIXME: two guests at the same time, one entry
    public function sign(string $name, string $text): void
    {
        $entries = array_reverse($this->all());
        $entries[] = ['name' => $name, 'text' => $text, 'date' => date('Y-m-d')];
        @mkdir(dirname($this->file), 0777, true);
        file_put_contents($this->file, json_encode($entries));
    }
}
