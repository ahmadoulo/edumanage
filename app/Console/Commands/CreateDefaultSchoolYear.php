<?php

namespace App\Console\Commands;

use App\Models\SchoolYear;
use Illuminate\Console\Command;

class CreateDefaultSchoolYear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'school:create-default-year';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a default school year and set it as active';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if there's already an active school year
        $existingActiveYear = SchoolYear::where('is_active', true)->first();
        
        if ($existingActiveYear) {
            $this->info("Une année scolaire active existe déjà : {$existingActiveYear->name}");
            return;
        }
        
        // Get current year
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        
        // Create default school year
        $schoolYear = SchoolYear::create([
            'name' => "{$currentYear}-{$nextYear}",
            'start_date' => "{$currentYear}-09-01", // September 1st of current year
            'end_date' => "{$nextYear}-07-31", // July 31st of next year
            'description' => "Année scolaire {$currentYear}-{$nextYear}",
            'is_active' => true,
            'is_archived' => false,
        ]);
        
        $this->info("Année scolaire par défaut créée : {$schoolYear->name}");
        $this->info("Période : {$schoolYear->start_date->format('d/m/Y')} - {$schoolYear->end_date->format('d/m/Y')}");
        $this->info("Statut : Active");
    }
}
