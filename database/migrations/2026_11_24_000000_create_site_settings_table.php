<?php

use Illuminate\Database\Migrations\Migration;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Schema;

/**
 * Optional: the table is also created automatically the first time
 * settings are saved from Admin › Site Settings.
 * Run alone with:
 *   php artisan migrate --path=database/migrations/2026_11_24_000000_create_site_settings_table.php
 */
class CreateSiteSettingsTable extends Migration
{
    public function up()
    {
        SiteSettings::ensureTable();
    }

    public function down()
    {
        Schema::dropIfExists(SiteSettings::TABLE);
    }
}
