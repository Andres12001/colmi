<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Plan;
use App\Models\PlanMpPrice;

return new class extends Migration
{
    public function up(): void
    {
        $prices = [
            'premium'   => 4990,
            'ilimitado' => 9990,
        ];

        foreach ($prices as $slug => $price) {
            $plan = Plan::where('slug', $slug)->first();
            if ($plan) {
                PlanMpPrice::updateOrCreate(
                    ['plan_id' => $plan->id],
                    ['price' => $price, 'currency' => 'CLP']
                );
            }
        }
    }

    public function down(): void
    {
        PlanMpPrice::whereHas('plan', fn($q) => $q->whereIn('slug', ['premium', 'ilimitado']))->delete();
    }
};
