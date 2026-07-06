<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuickOrderSetting extends Model
{
    protected $fillable = ['shop_id', 'settings'];

    protected function casts(): array
    {
        return ['settings' => 'array'];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Default settings.
     */
    public static function defaults(): array
    {
        return [
            'min_qty'     => null,
            'max_qty'     => null,
            'hide_oos'    => true,
            'hide_sku'    => false,
            'hide_stock'  => false,
            'hide_tags'   => [],
            'show_images' => false,
        ];
    }

    /**
     * Get effective settings for a shop (merged with defaults).
     */
    public function effective(): array
    {
        return array_merge(static::defaults(), $this->settings ?? []);
    }

    /**
     * Get effective settings for a shop by shop_id.
     */
    public static function forShop(int $shopId): array
    {
        $row = static::where('shop_id', $shopId)->first();

        return $row ? $row->effective() : static::defaults();
    }
}
