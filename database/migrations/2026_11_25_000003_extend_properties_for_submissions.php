<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('district')->nullable()->index();
            $table->string('city')->nullable()->index();
            $table->string('area')->nullable();
            $table->string('village')->nullable();
            $table->string('postal_code', 12)->nullable();
            $table->decimal('area_size', 12, 2)->nullable();
            $table->string('area_unit', 12)->default('sq ft');
            $table->string('furnishing', 24)->nullable();
            $table->boolean('negotiable')->default(false);
            $table->unsignedBigInteger('security_deposit')->nullable();
            $table->string('owner_email')->nullable();
            $table->string('whatsapp_number', 25)->nullable();
            $table->boolean('contact_allowed')->default(true);
            $table->boolean('display_phone')->default(true);
            $table->boolean('display_address')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn([
                'owner_id',
                'district',
                'city',
                'area',
                'village',
                'postal_code',
                'area_size',
                'area_unit',
                'furnishing',
                'negotiable',
                'security_deposit',
                'owner_email',
                'whatsapp_number',
                'contact_allowed',
                'display_phone',
                'display_address',
            ]);
        });
    }
};
