<?php
/**
 * Script d'obfuscation du code
 * 
 * Ce script obfusque le code PHP pour le rendre difficile à comprendre et à modifier.
 * À utiliser avant de déployer le code en production.
 */

// Créer le répertoire de sortie s'il n'existe pas
if (!is_dir('../obfuscated')) {
    mkdir('../obfuscated', 0755, true);
}

// Fonction pour obfusquer un fichier PHP
function obfuscateFile($inputFile, $outputFile) {
    // Lire le contenu du fichier
    $content = file_get_contents($inputFile);
    
    // Conserver l'en-tête de copyright
    $copyrightHeader = '';
    if (preg_match('/\/\*\*.*?\*\//s', $content, $matches)) {
        $copyrightHeader = $matches[0] . "\n\n";
        $content = str_replace($matches[0], '', $content);
    }
    
    // Supprimer les commentaires et les espaces inutiles
    $content = preg_replace('!/\*.*?\*/!s', '', $content);
    $content = preg_replace('/\n\s*\n/', "\n", $content);
    $content = preg_replace('/\/\/.*/', '', $content);
    
    // Obfusquer les noms de variables locales
    $varCounter = 0;
    $localVars = [];
    
    // Trouver toutes les fonctions et méthodes
    preg_match_all('/function\s+(\w+)\s*\((.*?)\)\s*{/s', $content, $functions, PREG_SET_ORDER);
    
    foreach ($functions as $function) {
        $functionName = $function[1];
        $parameters = $function[2];
        
        // Extraire les paramètres
        preg_match_all('/\$(\w+)/', $parameters, $params);
        
        foreach ($params[1] as $param) {
            if (!isset($localVars[$functionName])) {
                $localVars[$functionName] = [];
            }
            $localVars[$functionName][$param] = '_p' . $varCounter++;
        }
        
        // Trouver les variables locales dans le corps de la fonction
        preg_match('/function\s+' . preg_quote($functionName) . '\s*\(.*?\)\s*{(.*?)}/s', $content, $body);
        
        if (isset($body[1])) {
            preg_match_all('/\$(\w+)\s*=/', $body[1], $vars);
            
            foreach ($vars[1] as $var) {
                if ($var != 'this' && !in_array($var, $params[1])) {
                    if (!isset($localVars[$functionName])) {
                        $localVars[$functionName] = [];
                    }
                    if (!isset($localVars[$functionName][$var])) {
                        $localVars[$functionName][$var] = '_v' . $varCounter++;
                    }
                }
            }
        }
    }
    
    // Remplacer les noms de variables locales
    foreach ($localVars as $function => $vars) {
        foreach ($vars as $original => $obfuscated) {
            $pattern = '/function\s+' . preg_quote($function) . '\s*\((.*?)\)\s*{(.*?)}/s';
            preg_match($pattern, $content, $matches);
            
            if (isset($matches[2])) {
                $body = $matches[2];
                $newBody = preg_replace('/\$' . preg_quote($original) . '\b/', '$' . $obfuscated, $body);
                $content = str_replace($body, $newBody, $content);
            }
            
            // Remplacer aussi dans les paramètres
            $pattern = '/function\s+' . preg_quote($function) . '\s*\((.*?)\)/s';
            preg_match($pattern, $content, $matches);
            
            if (isset($matches[1])) {
                $params = $matches[1];
                $newParams = preg_replace('/\$' . preg_quote($original) . '\b/', '$' . $obfuscated, $params);
                $content = str_replace('function ' . $function . '(' . $params . ')', 
                                      'function ' . $function . '(' . $newParams . ')', $content);
            }
        }
    }
    
    // Ajouter une couche de protection supplémentaire
    $content = "<?php\n" . $copyrightHeader . "eval(base64_decode('" . 
               base64_encode('?>' . $content) . "'));";
    
    // Écrire le contenu obfusqué dans le fichier de sortie
    file_put_contents($outputFile, $content);
    
    echo "Fichier obfusqué: $inputFile -> $outputFile\n";
}

// Fonction pour parcourir récursivement les répertoires
function obfuscateDirectory($inputDir, $outputDir) {
    $items = scandir($inputDir);
    
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') {
            continue;
        }
        
        $inputPath = $inputDir . '/' . $item;
        $outputPath = $outputDir . '/' . $item;
        
        if (is_dir($inputPath)) {
            if (!is_dir($outputPath)) {
                mkdir($outputPath, 0755, true);
            }
            obfuscateDirectory($inputPath, $outputPath);
        } elseif (pathinfo($inputPath, PATHINFO_EXTENSION) == 'php') {
            obfuscateFile($inputPath, $outputPath);
        } else {
            // Copier les fichiers non PHP tels quels
            copy($inputPath, $outputPath);
        }
    }
}

// Démarrer l'obfuscation
obfuscateDirectory('../app', '../obfuscated/app');
obfuscateDirectory('../resources', '../obfuscated/resources');
obfuscateDirectory('../routes', '../obfuscated/routes');
obfuscateDirectory('../config', '../obfuscated/config');

echo "Obfuscation terminée avec succès!\n";
