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
        // Vérifier si la table existe déjà
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
            
            // Insérer les paramètres par défaut
            $this->insertDefaultSettings();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
    
    /**
     * Insère les paramètres par défaut
     */
    private function insertDefaultSettings(): void
    {
        $settings = [
            [
                'key' => 'app_name',
                'value' => 'EduManage Pro',
            ],
            [
                'key' => 'app_description',
                'value' => 'Système de gestion scolaire',
            ],
            [
                'key' => 'app_version',
                'value' => '1.0.0',
            ],
            [
                'key' => 'app_logo',
                'value' => 'logo.png',
            ],
            [
                'key' => 'app_favicon',
                'value' => 'favicon.ico',
            ],
            [
                'key' => 'app_theme',
                'value' => 'default',
            ],
            [
                'key' => 'app_locale',
                'value' => 'fr',
            ],
            [
                'key' => 'app_timezone',
                'value' => 'Africa/Casablanca',
            ],
            [
                'key' => 'app_date_format',
                'value' => 'd/m/Y',
            ],
            [
                'key' => 'app_time_format',
                'value' => 'H:i',
            ],
            [
                'key' => 'app_currency',
                'value' => 'MAD',
            ],
            [
                'key' => 'app_currency_symbol',
                'value' => 'DH',
            ],
            [
                'key' => 'app_currency_position',
                'value' => 'after',
            ],
            [
                'key' => 'app_decimal_separator',
                'value' => ',',
            ],
            [
                'key' => 'app_thousand_separator',
                'value' => ' ',
            ],
            [
                'key' => 'app_decimal_places',
                'value' => '2',
            ],
            [
                'key' => '_install_id',
                'value' => $this->generateInstallId(),
            ],
            [
                'key' => '_install_date',
                'value' => now()->format('Y-m-d H:i:s'),
            ],
            [
                'key' => '_last_check',
                'value' => now()->format('Y-m-d H:i:s'),
            ],
        ];
        
        // Insérer les paramètres
        foreach ($settings as $setting) {
            DB::table('settings')->insert([
                'key' => $setting['key'],
                'value' => $setting['value'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
    
    /**
     * Génère un identifiant d'installation unique
     *
     * @return string
     */
    private function generateInstallId(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
};
