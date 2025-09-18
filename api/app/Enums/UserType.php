<?php

namespace App\Enums;

use App\Enums\Concerns\Arrayable;

enum UserType: int
{
    use Arrayable;
     
    case PROFESSOR = 1;
    case STUDENT = 2;
    //
}
