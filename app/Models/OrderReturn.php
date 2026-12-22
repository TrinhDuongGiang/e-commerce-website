<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'delivery_boy_id',
        'assignment_type',
        'pickup_image',
        'store_image',
        'reason',
        'rejection_reason',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryBoy()
    {
        return $this->belongsTo(User::class, 'delivery_boy_id');
    }

    public function getStoreOwnerAttribute()
    {
        return $this->order->admin;
    }

    public function processReturnPayment($imagePath)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($imagePath) {
            $return = self::whereKey($this->id)
                ->lockForUpdate()
                ->first();

            if (!$return || $return->status !== 'picked_up') {
                return 0;
            }

            $app = DeliveryApplication::where('delivery_boy_id', $return->delivery_boy_id)
                ->where('status', 'approved')
                ->first();

            $fee = $app ? $app->delivery_fee : 0;

            $storeOwner = $return->storeOwner;
            $deliveryBoy = $return->deliveryBoy;

            if ($fee > 0 && $deliveryBoy) {
                $deliveryBoy->increment('balance', $fee);
            }

            $return->update([
                'status' => 'completed',
                'store_image' => $imagePath
            ]);

            return $fee > 0 ? $fee : 0;
        });
    }
}
