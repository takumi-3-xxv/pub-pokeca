<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shop extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'prefecture_id',
        'zip_code',
        'address',
        'phone',
        'email',
        'url_sns',
        'sns_category_id',
        'url_shop',
    ];

    public function prefecture(): BelongsTo
    {
        return $this->belongsTo(Prefecture::class);
    }

    public function sns_category(): BelongsTo
    {
        return $this->belongsTo(SnsCategory::class);
    }
}
