<?php

namespace App;

enum EarlyLeave: int
{
    case H1 = 1;
    case H2 = 2;
    case H3 = 3;
    case H4 = 4;
    case H5 = 5;
    case H6 = 6;
    case H7 = 7;
    case H8 = 8;
    case H9 = 9;

    public function time(): string
    {
        return match ($this) {
            self::H1 => '16:50:00',
            self::H2 => '15:00:00',
            self::H3 => '14:00:00',
            self::H4 => '13:00:00',
            self::H5 => '12:00:00',
            self::H6 => '11:00:00',
            self::H7 => '10:00:00',
            self::H8 => '09:00:00',
            self::H9 => '08:50:00',
        };
    }
}