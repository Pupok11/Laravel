<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('address');
            $t->string('phone', 20)->nullable();
            $t->timestamps();
        });
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->decimal('price', 10, 2);
            $t->unsignedInteger('duration_minutes');
            $t->timestamps();
        });
        Schema::create('master_service', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->unique(['user_id', 'service_id']);
            $t->timestamps();
        });
        Schema::create('cars', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('mark', 50);
            $t->string('model', 50);
            $t->timestamps();
        });
        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('branch_id')->constrained()->restrictOnDelete();
            $t->foreignId('service_id')->constrained()->restrictOnDelete();
            $t->foreignId('car_id')->constrained();
            $t->foreignId('master_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('starts_at');
            $t->enum('payment_method', ['cash', 'sbp'])->default('cash');
            $t->enum('status', ['New', 'Assigned', 'InProgress', 'Completed'])->default('New');
            $t->text('comment')->nullable();
            $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->unsignedTinyInteger('rating');
            $t->text('text');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['reviews', 'applications', 'cars', 'master_service', 'services', 'branches'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
