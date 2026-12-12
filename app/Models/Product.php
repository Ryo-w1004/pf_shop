<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\ProductStatus;

#[Fillable(['name','comment','category_id','price','pic1','pic2','pic3','sale_user_id'])]
class Product extends Model
{
    use SoftDeletes;
    protected $attributes = [
        'status' => 'listing',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProductStatus::class,
        ];
    }
}
