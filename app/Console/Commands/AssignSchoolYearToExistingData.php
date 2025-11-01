<?php

namespace App\Console\Commands;

use App\Models\SchoolYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Timetable;
use App\Models\Bulletin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AssignSchoolYearToExistingData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'school:assign-year-to-existing-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign the active school year to all existing data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get active school year
        $activeYear = SchoolYear::where('is_active', true)->first();
        
        if (!$activeYear) {
            $this->error("Aucune année scolaire active trouvée. Veuillez d'abord créer une année scolaire active.");
            return;
        }
        
        $this->info("Mise à jour des données existantes pour l'année scolaire : {$activeYear->name}");
        
        try {
            DB::beginTransaction();
            
            // Update school classes
            $classCount = SchoolClass::whereNull('school_year_id')->update(['school_year_id' => $activeYear->id]);
            $this->info("Classes mises à jour : {$classCount}");
            
            // Update subjects
            $subjectCount = Subject::whereNull('school_year_id')->update(['school_year_id' => $activeYear->id]);
            $this->info("Matières mises à jour : {$subjectCount}");
            
            // Update grades
            $gradeCount = Grade::whereNull('school_year_id')->update(['school_year_id' => $activeYear->id]);
            $this->info("Notes mises à jour : {$gradeCount}");
            
            // Update timetables
            $timetableCount = Timetable::whereNull('school_year_id')->update(['school_year_id' => $activeYear->id]);
            $this->info("Emplois du temps mis à jour : {$timetableCount}");
            
            // Update bulletins
            $bulletinCount = 0;
            $bulletins = Bulletin::whereNull('school_year_id')->get();
            foreach ($bulletins as $bulletin) {
                $bulletin->school_year_id = $activeYear->id;
                $bulletin->save();
                $bulletinCount++;
            }
            $this->info("Bulletins mis à jour : {$bulletinCount}");
            
            DB::commit();
            
            $this->info("Toutes les données existantes ont été associées à l'année scolaire active.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Une erreur s'est produite lors de la mise à jour des données : " . $e->getMessage());
        }
    }
}
