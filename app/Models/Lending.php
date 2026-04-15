<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
        'total',
        'description',
        'edited_by',
    ];
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function returnedItem()
    {
        return $this->hasOne(ReturnedItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}
