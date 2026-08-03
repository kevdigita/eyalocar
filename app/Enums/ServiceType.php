<?php

namespace App\Enums;

enum ServiceType: string
{
    case VEHICLE = 'vehicle';
    case DRIVER = 'driver';
    case GUIDE = 'guide';
    case FLEET = 'fleet';
    case PICKUP = 'pickup';
    case DELIVERY = 'delivery';
}
