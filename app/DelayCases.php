<?php

namespace App;

enum DelayCases: int
{
    Case H1 = 1;
    Case H2 = 2;
    Case H3 = 3;
    Case H4 = 4;
    Case H5 = 5;
    Case H6 = 6;
    Case H7 = 7;
    Case H8 = 8;
    Case H9 = 9;
    

    public function time():string{
        return match($this){
            self::H1 => '08:16:00',
            self::H2 => '09:15:00',
            self::H3 => '10:15:00',
            self::H4 => '11:15:00',
            self::H5 => '12:00:00',
            self::H6 => '13:15:00',
            self::H7 => '14:15:00',
            self::H8 => '15:15:00',
            self::H9 => '16:15:00',
            
        };
    }
        
}
