<?php

namespace App\Enums;

enum MutationType: string
{
    case STOCK_IN = 'in';                  
    case STOCK_OUT = 'out';
    case ADJUSTMENT_PLUS = 'adjustment_plus';
    case ADJUSTMENT_MINUS = 'adjustment_minus';
}