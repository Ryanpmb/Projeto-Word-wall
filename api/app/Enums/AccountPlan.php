<?php

namespace App\Enums;

use App\Enums\Concerns\Arrayable;

enum AccountPlan: int
{
    use Arrayable;
    
    case FREE = 1;
    case PAID = 2;
    //
}
