<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'pack',
        'price',
        'price_at',
        'ImgURL',
        'ImgFile',
        'alt',
        'ImgIconHash',
        'ImgHash',
        'pack_id',
        'rarity_id',
        'model_number_id',
        'category_id',
    ];

    public function rarity(): BelongsTo
    {
        return $this->belongsTo(Rarity::class);
    }

    public function pack(): BelongsTo
    {
        return $this->belongsTo(Pack::class);
    }

    public function model_number(): BelongsTo
    {
        return $this->belongsTo(ModelNumber::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function GetNameForSearch()
    {
        $name = $this->name;
        $name = str_replace('(', ' ', $name);
        $name = str_replace(')', ' ', $name);
        $name = str_replace('/', ' ', $name);
    
        if ($this->name_for_search)
            $name = $this->name_for_search;

        return $name;
    }

    public function GetAddStrForSearch($split = ' ')
    {
        $add_str = '';
        if ($this->model_number)
            $add_str = $split . str_replace(' ', '', $this->model_number->name);

        return $add_str;
    }
}
