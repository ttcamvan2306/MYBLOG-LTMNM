<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->boolean('is_reported')->default(false)->index()->after('status');
            $table->string('report_status', 20)->nullable()->index()->after('is_reported'); // pending | resolved | dismissed
            $table->text('report_reason')->nullable()->after('report_status');
            $table->foreignId('reported_by')->nullable()->after('report_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('reported_at')->nullable()->after('reported_by');
            $table->foreignId('reviewed_by')->nullable()->after('reported_at')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropConstrainedForeignId('reported_by');
            $table->dropColumn(['is_reported', 'report_status', 'report_reason', 'reported_at', 'reviewed_at']);
        });
    }
};
