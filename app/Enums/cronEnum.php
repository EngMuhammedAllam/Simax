<?php
namespace App\Enums;

enum cronEnum:int {
    case EveryMinute = 1;
    case EveryHour = 2;
    case daily = 3;
    case weekly = 4;
}
