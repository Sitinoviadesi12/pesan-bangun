<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table): void {
            $table->timestamp('activation_paid_at')->nullable()->after('approved_at');
            $table->date('subscription_ends_at')->nullable()->after('activation_paid_at');
        });

        Schema::create('store_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);
            $table->unsignedBigInteger('amount');
            $table->unsignedTinyInteger('duration_months')->default(0);
            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_method', 100)->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->text('notes')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['store_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_subscriptions');

        Schema::table('stores', function (Blueprint $table): void {
            $table->dropColumn(['activation_paid_at', 'subscription_ends_at']);
        });
    }
};
