<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseContentController extends Controller
{
    /**
     * Store a newly created content in storage.
     */
    public function store(Request $request, Course $course)
    {
        \Log::info('=== DEBUT AJOUT CONTENU ===');
        \Log::info('Course ID: ' . $course->id);
        \Log::info('User ID: ' . auth()->id());
        \Log::info('Course Teacher ID: ' . $course->teacher_id);
        \Log::info('Request data: ', $request->all());
        \Log::info('PHP upload_max_filesize: ' . ini_get('upload_max_filesize'));
        \Log::info('PHP post_max_size: ' . ini_get('post_max_size'));
        
        
        if (!$request->hasFile('file')) {
            \Log::error('Aucun fichier reçu dans la requête');
            return redirect()->back()
                ->with('error', 'Aucun fichier n\'a été reçu. Vérifiez que votre fichier ne dépasse pas ' . ini_get('upload_max_filesize') . ' (limite PHP).');
        }
        
        $file = $request->file('file');
        if (!$file->isValid()) {
            \Log::error('Fichier invalide: ' . $file->getErrorMessage());
            return redirect()->back()
                ->with('error', 'Erreur de fichier: ' . $file->getErrorMessage() . '. Limite PHP: ' . ini_get('upload_max_filesize'));
        }
        
        
        if ($course->teacher_id !== auth()->id()) {
            \Log::error('Accès non autorisé - User: ' . auth()->id() . ' vs Teacher: ' . $course->teacher_id);
            abort(403, 'Accès non autorisé');
        }

        $validatedData = $request->validate([
            'type' => 'required|in:video,document',
            'title' => 'required|string|max:255',
            'file' => [
                'required',
                'file',
                function ($attribute, $value, $fail) use ($request) {
                    if (!$value) return;
                    
                    $type = $request->input('type');
                    
                    if ($type === 'video') {
                        $allowedMimes = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
                        $extension = $value->getClientOriginalExtension();
                        
                        if (!in_array(strtolower($extension), $allowedMimes)) {
                            $fail('Le fichier vidéo doit être de type: ' . implode(', ', $allowedMimes));
                        }
                        
                        // Limite de taille pour vidéos: 100MB
                        if ($value->getSize() > 100 * 1024 * 1024) {
                            $fail('Le fichier vidéo ne doit pas dépasser 100MB.');
                        }
                    } elseif ($type === 'document') {
                        $allowedMimes = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
                        $extension = $value->getClientOriginalExtension();
                        
                        if (!in_array(strtolower($extension), $allowedMimes)) {
                            $fail('Le document doit être de type: ' . implode(', ', $allowedMimes));
                        }
                        
                        // Limite de taille pour documents: 10MB
                        if ($value->getSize() > 10 * 1024 * 1024) {
                            $fail('Le document ne doit pas dépasser 10MB.');
                        }
                    }
                }
            ],
            'duration' => 'nullable|integer|min:0',
            'is_preview' => 'nullable|boolean',
        ]);

        \Log::info('Validation passée');

        try {
            $file = $request->file('file');
            $type = $request->input('type');
            
            
            if (!$file || !$file->isValid()) {
                throw new \Exception('Fichier invalide ou trop volumineux. Limite actuelle: ' . ini_get('upload_max_filesize'));
            }
            
            \Log::info('Fichier reçu: ' . $file->getClientOriginalName());
            \Log::info('Type: ' . $type);
            
            
            $directory = $type === 'video' ? 'videos' : 'documents';
           
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($directory, $filename, 'public');
            
            \Log::info('Fichier uploadé: ' . $filePath);
            
           
            $position = $course->contents()->max('position') + 1;
            
            \Log::info('Position calculée: ' . $position);
            
           
            $content = CourseContent::create([
                'course_id' => $course->id,
                'title' => $request->input('title'),
                'type' => $type,
                'file_path' => $filePath,
                'file_type' => strtolower($file->getClientOriginalExtension()),
                'duration' => $request->input('duration') ?: null,
                'is_preview' => $request->has('is_preview') ? true : false,
                'position' => $position,
            ]);

            \Log::info('Contenu créé avec ID: ' . $content->id);

            return redirect()->back()
                ->with('success', 'Contenu ajouté avec succès !');

        } catch (\Exception $e) {
            \Log::error('Erreur ajout contenu: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout du contenu : ' . $e->getMessage());
        }
    }

    /**
     * Update the specified content in storage.
     */
    public function update(Request $request, Course $course, CourseContent $content)
    {
        
        if ($course->teacher_id !== auth()->id() || $content->course_id !== $course->id) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:0',
            'is_preview' => 'boolean',
            'position' => 'required|integer|min:1',
        ]);

        try {
            $content->update([
                'title' => $request->input('title'),
                'duration' => $request->input('duration'),
                'is_preview' => $request->boolean('is_preview'),
                'position' => $request->input('position'),
            ]);

            return redirect()->back()
                ->with('success', 'Contenu mis à jour avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du contenu : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified content from storage.
     */
    public function destroy(Course $course, CourseContent $content)
    {
       
        if ($course->teacher_id !== auth()->id() || $content->course_id !== $course->id) {
            abort(403, 'Accès non autorisé');
        }

        try {
            // Supprimer le fichier
            Storage::disk('public')->delete($content->file_path);
            
            // Supprimer le contenu
            $content->delete();

            return redirect()->back()
                ->with('success', 'Contenu supprimé avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du contenu : ' . $e->getMessage());
        }
    }

    /**
     * Reorder course contents.
     */
    public function reorder(Request $request, Course $course)
    {
        
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'contents' => 'required|array',
            'contents.*' => 'exists:course_contents,id'
        ]);

        try {
            foreach ($request->input('contents') as $position => $contentId) {
                CourseContent::where('id', $contentId)
                    ->where('course_id', $course->id)
                    ->update(['position' => $position + 1]);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
