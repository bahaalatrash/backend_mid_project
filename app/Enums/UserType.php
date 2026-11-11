<?php

namespace App\Enums;

enum UserType: string
{
    case SUPERADMIN = 'superadmin';
    case EMPLOYEE = 'employee';
    case CUSTOMER = 'customer';
}
