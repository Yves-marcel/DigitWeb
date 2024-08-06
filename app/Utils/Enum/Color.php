<?php

namespace App\Utils\Enum;

enum Color: string
{
    case GRAY = 'gray';
    case WARNING = 'warning';
    case SUCCESS = 'success';
    case DANGER = 'danger';
}
