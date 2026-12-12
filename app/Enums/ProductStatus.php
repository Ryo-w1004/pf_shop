<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Listing = 'listing';
    case Trading = 'trading';
    case Shipping = 'shipping';
    case Completed = 'completed';

}
