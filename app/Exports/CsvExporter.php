<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Response;

class CsvExporter
{
    /**
     * Exporte une collection de données au format CSV
     *
     * @param Collection $data Les données à exporter
     * @param array $headers Les en-têtes du CSV
     * @param string $filename Le nom du fichier
     * @param string $delimiter Le délimiteur à utiliser
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public static function export(Collection $data, array $headers, string $filename, string $delimiter = ';')
    {
        $callback = function() use ($data, $headers, $delimiter) {
            $file = fopen('php://output', 'w');
            
            // Ajouter les en-têtes
            fputcsv($file, $headers, $delimiter);
            
            // Ajouter les données
            foreach ($data as $row) {
                fputcsv($file, $row, $delimiter);
            }
            
            fclose($file);
        };
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        return Response::stream($callback, 200, $headers);
    }
}
