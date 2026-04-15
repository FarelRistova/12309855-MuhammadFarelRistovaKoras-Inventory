<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReturnedItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'lending_id',
        'description',
        'edited_by',
        'return_date',
    ];

    protected $casts = [
        'return_date' => 'datetime',
    ];

    public function lending()
    {
        return $this->belongsTo(Lending::class);
    }
}
