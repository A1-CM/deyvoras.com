<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stripe_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('stripe_subscription_id')->unique();
            $table->string('stripe_customer_id')->nullable()->index();
            $table->string('customer_name', 100)->nullable();
            $table->string('customer_email')->nullable()->index();
            $table->string('plan', 32);
            $table->string('billing', 16);
            $table->string('status', 32)->index();
            $table->string('currency', 3)->default('usd');
            $table->timestamp('current_period_end')->nullable();
            $table->boolean('cancel_at_period_end')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stripe_subscriptions');
    }
};
