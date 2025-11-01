<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use App\Models\StudentTransfer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BackupService
{
    /**
     * Crée une sauvegarde des données d'un étudiant avant son transfert
     *
     * @param Student $student L'étudiant à sauvegarder
     * @param StudentTransfer $transfer Le transfert associé
     * @return string Le chemin du fichier de sauvegarde
     */
    public function backupStudentData(Student $student, StudentTransfer $transfer)
    {
        try {
            // Récupérer toutes les données associées à l'étudiant
            $user = $student->user;
            $guardians = $student->guardians;
            $class = $student->class;
            
            // Créer un tableau avec toutes les données
            $data = [
                'transfer_id' => $transfer->id,
                'transfer_date' => now()->format('Y-m-d H:i:s'),
                'student' => $student->toArray(),
                'user' => $user ? $user->toArray() : null,
                'guardians' => $guardians ? $guardians->toArray() : [],
                'class' => $class ? $class->toArray() : null,
                // Ajouter d'autres relations si nécessaire
            ];
            
            // Créer un nom de fichier unique
            $filename = 'student_backup_' . $student->id . '_' . now()->format('Y-m-d_His') . '.json';
            
            // Sauvegarder les données dans un fichier JSON
            Storage::disk('local')->put('backups/' . $filename, json_encode($data, JSON_PRETTY_PRINT));
            
            Log::info('Sauvegarde des données de l\'étudiant créée', [
                'student_id' => $student->id,
                'transfer_id' => $transfer->id,
                'filename' => $filename
            ]);
            
            return 'backups/' . $filename;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la sauvegarde des données de l\'étudiant', [
                'student_id' => $student->id,
                'transfer_id' => $transfer->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Restaure les données d'un étudiant à partir d'une sauvegarde
     *
     * @param string $backupPath Le chemin du fichier de sauvegarde
     * @return bool Succès de la restauration
     */
    public function restoreStudentData($backupPath)
    {
        try {
            // Vérifier si le fichier existe
            if (!Storage::disk('local')->exists($backupPath)) {
                throw new \Exception('Fichier de sauvegarde non trouvé: ' . $backupPath);
            }
            
            // Lire le fichier de sauvegarde
            $json = Storage::disk('local')->get($backupPath);
            $data = json_decode($json, true);
            
            if (!$data) {
                throw new \Exception('Impossible de décoder les données de sauvegarde');
            }
            
            // Restaurer les données de l'étudiant
            $student = Student::find($data['student']['id']);
            if (!$student) {
                throw new \Exception('Étudiant non trouvé: ' . $data['student']['id']);
            }
            
            // Mettre à jour l'étudiant avec les données sauvegardées
            $student->update($data['student']);
            
            // Restaurer les autres données si nécessaire
            // ...
            
            Log::info('Données de l\'étudiant restaurées avec succès', [
                'student_id' => $student->id,
                'backup_path' => $backupPath
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la restauration des données de l\'étudiant', [
                'backup_path' => $backupPath,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
}
