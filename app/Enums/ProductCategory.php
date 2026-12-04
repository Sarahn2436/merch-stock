<?php

namespace App\Enums;
// the categories each product will fall in to
enum ProductCategory: string
{
    case Apparel = 'Apparel';
    case Drinkware = 'Drinkware';
    case Bags = 'Bags';
    case Stationery = 'Stationery';
}