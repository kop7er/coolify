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
        Schema::create('standalone_influxdbs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('name');
            $table->string('description')->nullable();

            $table->string('influxdb_admin_user')->default('admin');
            $table->text('influxdb_admin_password');
            $table->string('influxdb_admin_token')->nullable();
            $table->string('influxdb_org')->default('coolify');
            $table->string('influxdb_bucket')->default('default');
            $table->string('influxdb_init_mode')->default('setup');

            $table->boolean('is_log_drain_enabled')->default(false);
            $table->boolean('is_include_timestamps')->default(false);
            $table->softDeletes();

            $table->string('status')->default('exited');

            $table->string('image')->default('influxdb:2.7');

            $table->boolean('is_public')->default(false);
            $table->integer('public_port')->nullable();
            $table->text('ports_mappings')->nullable();

            $table->string('limits_memory')->default('0');
            $table->string('limits_memory_swap')->default('0');
            $table->integer('limits_memory_swappiness')->default(60);
            $table->string('limits_memory_reservation')->default('0');

            $table->string('limits_cpus')->default('0');
            $table->string('limits_cpuset')->nullable()->default(null);
            $table->integer('limits_cpu_shares')->default(1024);

            $table->timestamp('started_at')->nullable();
            $table->morphs('destination');
            $table->foreignId('environment_id')->nullable();

            $table->string('config_hash')->nullable();
            $table->text('custom_docker_run_options')->nullable();

            $table->timestamp('last_online_at')->nullable();

            $table->integer('restart_count')->default(0);
            $table->timestamp('last_restart_at')->nullable();
            $table->string('last_restart_type')->nullable();

            $table->timestamps();
        });
        Schema::table('environment_variables', function (Blueprint $table) {
            $table->foreignId('standalone_influxdb_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standalone_influxdbs');
        Schema::table('environment_variables', function (Blueprint $table) {
            $table->dropColumn('standalone_influxdb_id');
        });
    }
};
