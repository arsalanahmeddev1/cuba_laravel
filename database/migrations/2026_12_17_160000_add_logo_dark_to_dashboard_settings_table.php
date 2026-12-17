<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dashboard_settings', function (Blueprint $table) {
            $table->string('logo_light_path')->nullable()->after('id');
            $table->string('logo_dark_path')->nullable()->after('logo_light_path');
        });

        if (Schema::hasColumn('dashboard_settings', 'logo_path')) {
            foreach (DB::table('dashboard_settings')->orderBy('id')->get() as $row) {
                DB::table('dashboard_settings')->where('id', $row->id)->update([
                    'logo_light_path' => $row->logo_path,
                    'logo_dark_path' => $row->logo_path,
                ]);
            }

            Schema::table('dashboard_settings', function (Blueprint $table) {
                $table->dropColumn('logo_path');
            });
        }
    }

    public function down(): void
    {
        Schema::table('dashboard_settings', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('id');
        });

        foreach (DB::table('dashboard_settings')->orderBy('id')->get() as $row) {
            DB::table('dashboard_settings')->where('id', $row->id)->update([
                'logo_path' => $row->logo_light_path ?: $row->logo_dark_path,
            ]);
        }

        Schema::table('dashboard_settings', function (Blueprint $table) {
            $table->dropColumn(['logo_light_path', 'logo_dark_path']);
        });
    }
};
