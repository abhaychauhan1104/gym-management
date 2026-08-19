<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `user_memberships` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `user_memberships` MODIFY COLUMN `status` ENUM('active', 'expired', 'cancelled') NOT NULL DEFAULT 'active'");
    }
};
