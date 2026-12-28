<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_schools', function (Blueprint $table) {
            $table->string('headmaster_status', 10)->default('definitif')->after('headmaster_staff_id');
            $table->string('student_affairs_deputy_status', 10)->default('definitif')->after('student_affairs_deputy_staff_id');
            $table->string('administration_coordinator_status', 10)->default('definitif')->after('administration_coordinator_staff_id');
            $table->string('administration_coordinator_title', 100)->default('Koordinator Tata Usaha')->after('administration_coordinator_status');
        });
    }

    public function down(): void
    {
        Schema::table('core_schools', function (Blueprint $table) {
            $table->dropColumn([
                'headmaster_status',
                'student_affairs_deputy_status',
                'administration_coordinator_status',
                'administration_coordinator_title',
            ]);
        });
    }
};
