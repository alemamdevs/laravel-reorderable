<?php

namespace Atomcoder\LaravelReorderable\Enums;

enum SortDirection: string
{
    case Asc = 'asc';
    case Desc = 'desc';

    public static function fromValue(self|string|null $direction): self
    {
        if ($direction instanceof self) {
            return $direction;
        }

        return match (strtolower($direction ?? 'asc')) {
            'desc' => self::Desc,
            default => self::Asc,
        };
    }
}
