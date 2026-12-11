<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StripeSubscription extends Model
{
    protected $fillable = [
        'organization_id',
        'stripe_subscription_id',
        'stripe_customer_id',
        'customer_name',
        'customer_email',
        'plan',
        'billing',
        'status',
        'currency',
        'current_period_end',
        'cancel_at_period_end',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    protected function casts(): array
    {
        return [
            'current_period_end' => 'datetime',
            'cancel_at_period_end' => 'boolean',
        ];
    }
}
