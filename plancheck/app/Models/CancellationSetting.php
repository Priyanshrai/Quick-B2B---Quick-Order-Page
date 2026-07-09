<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellationSetting extends Model
{
    protected $fillable = [
        'shop_id', 'enabled', 'auto_refund', 'eligible_hours', 'texts', 'design'
    ];
    protected $casts = [
        'texts' => 'array',
        'design' => 'array',
    ];
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
