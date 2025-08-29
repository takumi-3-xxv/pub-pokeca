<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'log_category_id',
        'mt_id',
        'ip',
        'user-agent',
        'description',
    ];

    public function log_category(): BelongsTo
    {
        return $this->belongsTo(LogCategory::class);
    }
}
