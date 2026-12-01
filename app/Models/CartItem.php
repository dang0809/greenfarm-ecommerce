<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CartItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Khôi phục (nếu đã xóa mềm) hoặc tạo mới dòng giỏ hàng với số lượng xác định.
     */
    public static function setItemQuantity(int $cartId, int $productId, int $quantity, ?self $existing): self
    {
        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            $existing->update(['quantity' => $quantity]);

            return $existing;
        }

        return self::create([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }
}