<?php

namespace App;

enum checktype: string
{
    case I = 'I';
    case O = 'O';
    public static function check_type_clean(string $value){
        $clean = strtoupper(trim($value));
        if($clean==='0'){
            $clean='O';
        }
        return self::tryFrom($clean);
    }
}
