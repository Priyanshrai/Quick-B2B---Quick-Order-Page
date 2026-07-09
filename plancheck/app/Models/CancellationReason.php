<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellationReason extends Model
{
    protected $fillable = [
        'shop_id', 'name', 'value', 'order', 'enabled'
    ];
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
