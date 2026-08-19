<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('user_memberships', 'paused_at')) {
                $table->timestamp('paused_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('user_memberships', 'total_paused_days')) {
                $table->integer('total_paused_days')->default(0)->after('paused_at');
            }
            if (!Schema::hasColumn('user_memberships', 'frozen_at')) {
                $table->timestamp('frozen_at')->nullable()->after('total_paused_days');
            }
            if (!Schema::hasColumn('user_memberships', 'freeze_end_date')) {
                $table->date('freeze_end_date')->nullable()->after('frozen_at');
            }
        });

        Schema::create('membership_freeze_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_membership_id')->constrained('user_memberships')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('freeze_days');
            $table->text('reason')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('membership_upgrades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_membership_id')->constrained('user_memberships')->onDelete('cascade');
            $table->foreignId('from_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->foreignId('to_plan_id')->constrained('membership_plans')->onDelete('cascade');
            $table->decimal('remaining_value', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->foreignId('payment_id')->nullable()->constrained('payments')->onDelete('set null');
            $table->string('status')->default('completed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_upgrades');
        Schema::dropIfExists('membership_freeze_requests');

        Schema::table('user_memberships', function (Blueprint $table) {
            $table->dropColumn(['paused_at', 'total_paused_days', 'frozen_at', 'freeze_end_date']);
        });
    }
};
