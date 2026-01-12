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
        Schema::create('server_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->integer('gridpane_id');
            $table->string('label');
            $table->string('ip');
            $table->string('region');
            $table->string('sub_id');
            $table->string('subdomain');
            $table->string('database');
            $table->string('webserver');
            $table->string('os_version');
            $table->string('status');
            $table->string('cpu')->nullable();
            $table->string('ram')->nullable();
            $table->string('region_label');
            $table->integer('user_id');
            $table->integer('provider_id');
            $table->integer('failover_id')->nullable();
            $table->integer('high_availability_sync_interval');
            $table->dateTime('high_availability_synced_at')->nullable();
            $table->string('high_availability_sync_status')->nullable();
            $table->string('temp_pass')->nullable();
            $table->string('callback_token')->nullable();
            $table->boolean('is_wsod');
            $table->string('record_id');
            $table->uuid('uuid');
            $table->boolean('us_enabled');
            $table->integer('us_frequency');
            $table->boolean('is_mysql_slow_query_log');
            $table->integer('mysql_long_query_time');
            $table->boolean('is_mysql_restarted_after_changing_params');
            $table->boolean('is_health_check_running');
            $table->boolean('is_paired');
            $table->boolean('is_preemptive_support_on');
            $table->boolean('is_multisite_preemptive_support_on');
            $table->string('server_key');
            $table->boolean('update_backups');
            $table->boolean('beta_server');
            $table->timestamps();
        });
        
        Schema::create('servers_to_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->constrained('server_groups')->onDete('cascade');
            $table->foreignId('group_id')->constrained('server_groups')->onDelete('cascade');;
        });

        Schema::create('server_system_users', function (Blueprint $table) {
            $table->id();
            $table->integer('gridpane_id');
            $table->foreignId('server_id')->constrained('servers')->onDelete('cascade');
            $table->integer('gridpane_user_id');
            $table->string('username');
            $table->text('details')->nullable();
            $table->string('status');
            $table->text('public_key')->nullable();
            $table->boolean('sudo');
            $table->boolean('ssh_access');
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('hosted_sites', function (Blueprint $table) {
            $table->id();
            $table->integer('gridpane_id');
            $table->string('url');
            $table->boolean('is_wsod');
            $table->boolean('is_sso');
            $table->boolean('is_ssl');
            $table->string('ssl_status')->nullable();
            $table->foreignId('server_id')->constrained('servers')->onDelete('cascade');
            $table->integer('gridpane_user_id');
            $table->foreignId('system_user_id')->constrained('server_system_users')->onDelete('cascade');
            $table->integer('bundle_id')->nullable();
            $table->integer('domain_id')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->dateTime('failover_set_at')->nullable();
            $table->string('auto_update_status')->nullable();
            $table->string('auto_update_result_link')->nullable();
            $table->integer('multisites');
            $table->string('php_version');
            $table->string('www')->nullable();
            $table->string('root')->nullable();
            $table->string('waf');
            $table->boolean('remote_bup');
            $table->boolean('local_bup');
            $table->integer('local_bup_threshold');
            $table->boolean('automatic_updates');
            $table->boolean('http_auth');
            $table->boolean('dbport_open');
            $table->string('nginx_caching')->nullable();
            $table->boolean('subdirectory_multi_user');
            $table->boolean('subdomain_multi_user');
            $table->boolean('sendgrid_provider');
            $table->string('wp_config')->nullable();
            $table->boolean('is_debug');
            $table->dateTime('built_at')->nullable();
            $table->boolean('clickjacking_protection');
            $table->boolean('gp_ultimo');
            $table->dateTime('staging_site_built_at')->nullable();
            $table->dateTime('update_site_built_at')->nullable();
            $table->string('type');
            $table->boolean('is_monitored');
            $table->string('monitor_status')->nullable();
            $table->boolean('wp_vulns_found');
            $table->string('pm');
            $table->string('date_timezone');
            $table->integer('max_execution_time');
            $table->integer('max_file_uploads');
            $table->integer('max_input_time');
            $table->integer('max_input_vars');
            $table->integer('memory_limit');
            $table->integer('post_max_size');
            $table->integer('default_socket_timeout');
            $table->integer('session_cookie_lifetime');
            $table->integer('session_gc_maxlifetime');
            $table->boolean('short_open_tag');
            $table->integer('upload_max_filesize');
            $table->integer('pm_max_children');
            $table->integer('pm_start_servers');
            $table->integer('pm_max_spare_servers');
            $table->integer('pm_min_spare_servers');
            $table->integer('pm_max_requests');
            $table->integer('pm_process_idle_timeout');
            // Lightspeed Data Goes Here But We Don't Use It
            $table->integer('lsapi')->nullable();
            $table->integer('lsapi_max_connections')->nullable();
            $table->integer('lsapi_children')->nullable();
            $table->integer('lsapi_initial_request_timeout')->nullable();
            $table->integer('lsapi_retry_timeout')->nullable();
            $table->integer('lsapi_app_instances')->nullable();
            $table->integer('lsapi_max_reqs')->nullable();
            $table->integer('lsapi_max_idle')->nullable();
            $table->boolean('ls_page_caching');
            $table->boolean('ls_redis_object_caching');
            // End Lightspeed Data
            $table->dateTime('grace_period_up_to')->nullable();
            $table->dateTime('php_settings_synced_at')->nullable();
            $table->boolean('is_git_configured');
            $table->boolean('is_git_full_configured');
            $table->boolean('fortress');
            $table->boolean('fortress_was_enabled')->nullable();
            $table->boolean('object_cache_pro')->nullable();
            $table->boolean('object_cache_pro_was_enabled')->nullable();
            $table->boolean('object_cache_pro_unlicensed');
            $table->integer('ephemeral_duration')->nullable();
            $table->dateTime('ephemeral_build_date')->nullable();
            $table->json('site_security_settings');
            $table->json('site_customizer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hosted_sites');
        Schema::dropIfExists('server_system_users');
        Schema::dropIfExists('servers_to_groups');
        Schema::dropIfExists('servers');
        Schema::dropIfExists('server_groups');
    }
};
