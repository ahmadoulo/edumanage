<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseContent;
use App\Models\CourseEnrollmentRequest;
use App\Models\User;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with(['category.level', 'contents'])
            ->where('teacher_id', auth()->id())
            ->latest()
            ->paginate(9);

        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::with('level')->get();
        $levels = Level::orderBy('order')->get();
        return view('courses.create', compact('categories', 'levels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        try {
            DB::beginTransaction();

            // Créer le cours
            $courseData = $request->validated();
            $courseData['teacher_id'] = auth()->id();

            // Gérer l'upload de l'image de couverture
            if ($request->hasFile('thumbnail')) {
                $courseData['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'thumbnails');
            }

            // Retirer les contenus de la validation du cours
            $contents = $courseData['contents'] ?? [];
            unset($courseData['contents']);

            $course = Course::create($courseData);

            // Gérer les contenus du cours
            if (!empty($contents)) {
                $this->storeContents($course, $contents, $request->file('contents') ?? []);
            }

            DB::commit();

            return redirect()->route('courses.index')
                ->with('success', 'Cours créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du cours : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
       
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $course->load(['category', 'contents' => function ($query) {
            $query->orderBy('position');
        }]);

        // Load ratings with user information for teacher management
        $ratings = $course->ratings()
            ->with('user')
            ->latest()
            ->get();

        // Calculate rating stats
        $averageRating = $course->average_rating;
        $totalRatings = $ratings->count();
        $ratingDistribution = [];
        
        for ($i = 1; $i <= 5; $i++) {
            $count = $ratings->where('rating', $i)->count();
            $ratingDistribution[$i] = [
                'count' => $count,
                'percentage' => $totalRatings > 0 ? round(($count / $totalRatings) * 100) : 0
            ];
        }

        return view('courses.show', compact('course', 'ratings', 'averageRating', 'totalRatings', 'ratingDistribution'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $categories = Category::with('level')->get();
        $levels = Level::orderBy('order')->get();
        $course->load(['contents' => function ($query) {
            $query->orderBy('position');
        }]);

        return view('courses.edit', compact('course', 'categories', 'levels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        try {
            $courseData = $request->validated();

            // l'image de couverture
            if ($request->hasFile('thumbnail')) {
                
                if ($course->thumbnail) {
                    Storage::disk('public')->delete($course->thumbnail);
                }
                
                $courseData['thumbnail'] = $this->uploadFile($request->file('thumbnail'), 'thumbnails');
            }

            $course->update($courseData);

            return redirect()->route('courses.index')
                ->with('success', 'Cours mis à jour avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour du cours : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
       
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        try {
            DB::beginTransaction();

            // Supprimer l'image de couverture
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }

            // Supprimer tous les fichiers de contenu
            foreach ($course->contents as $content) {
                Storage::disk('public')->delete($content->file_path);
            }

            // Supprimer le cours 
            $course->delete();

            DB::commit();

            return redirect()->route('courses.index')
                ->with('success', 'Cours supprimé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du cours : ' . $e->getMessage());
        }
    }

    /**
     * Upload un fichier vers le stockage.
     */
    private function uploadFile($file, $directory)
    {
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename, 'public');
    }

    /**
     * Stocker le contenu du cours.
     */
    private function storeContents(Course $course, array $contentsData, array $files)
    {
        foreach ($contentsData as $index => $contentData) {
            
            if (isset($files[$index]['file']) && $files[$index]['file'] instanceof \Illuminate\Http\UploadedFile) {
                $file = $files[$index]['file'];
                
                //répertoire de stockage
                $directory = $contentData['type'] === 'video' ? 'videos' : 'documents';
                
                
                $filePath = $this->uploadFile($file, $directory);
                
                //type de fichier
                $fileType = $file->getClientOriginalExtension();
                
                // Créer le contenu du cours
                CourseContent::create([
                    'course_id' => $course->id,
                    'title' => $contentData['title'] ?? 'Contenu sans titre',
                    'type' => $contentData['type'],
                    'file_path' => $filePath,
                    'file_type' => $fileType,
                    'duration' => $contentData['duration'] ?? null,
                    'is_preview' => isset($contentData['is_preview']) ? (bool)$contentData['is_preview'] : false,
                    'position' => $contentData['position'],
                ]);
            } else {
                \Log::warning('Fichier manquant pour le contenu', [
                    'index' => $index,
                    'contentData' => $contentData,
                    'available_files' => array_keys($files)
                ]);
            }
        }
    }

    /**
     * Browse courses for students (public course listing)
     */
    public function browse(Request $request)
    {
        $query = Course::with(['category.level', 'teacher', 'contents', 'ratings']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', function($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('teacher', function($teacherQuery) use ($search) {
                      $teacherQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Level filter
        if ($request->filled('level_id')) {
            $query->whereHas('category', function($categoryQuery) use ($request) {
                $categoryQuery->where('level_id', $request->get('level_id'));
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        // Price filter
        if ($request->filled('price_range')) {
            $priceRange = $request->get('price_range');
            switch ($priceRange) {
                case 'free':
                    $query->where('price', 0);
                    break;
                case 'under_100':
                    $query->where('price', '>', 0)->where('price', '<', 100);
                    break;
                case '100_500':
                    $query->whereBetween('price', [100, 500]);
                    break;
                case 'over_500':
                    $query->where('price', '>', 500);
                    break;
            }
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $courses = $query->paginate(12)->withQueryString();
        $categories = Category::with('level')->withCount('courses')->get();
        $levels = Level::orderBy('order')->get();

        return view('courses.browse', compact('courses', 'categories', 'levels'));
    }

    /**
     * View course details for students
     */
    public function viewForStudent(Course $course)
    {
        $course->load(['category.level', 'teacher', 'contents' => function ($query) {
            $query->orderBy('position');
        }]);

        $user = auth()->user();

        $isPurchased = $course->isPurchasedBy($user);
        
        $enrollmentRequest = $course->getEnrollmentRequestBy($user);
        
        $previewContent = $course->contents()->where('is_preview', true)->get();
        
        // Load ratings with user information, ordered by most recent first
        $ratings = $course->ratings()
            ->with('user')
            ->latest()
            ->get();
        
        // Get current user's rating if exists
        $userRating = $isPurchased ? $course->ratings()
            ->where('user_id', $user->id)
            ->first() : null;
        
        // Calculate rating stats
        $averageRating = $course->average_rating;
        $totalRatings = $ratings->count();
        $ratingDistribution = [];
        
        for ($i = 1; $i <= 5; $i++) {
            $count = $ratings->where('rating', $i)->count();
            $ratingDistribution[$i] = [
                'count' => $count,
                'percentage' => $totalRatings > 0 ? round(($count / $totalRatings) * 100) : 0
            ];
        }

        return view('courses.student-view', compact('course', 'isPurchased', 'previewContent', 'enrollmentRequest', 'ratings', 'userRating', 'averageRating', 'totalRatings', 'ratingDistribution'));
    }

    /**
     * Enroll/Request enrollment for a course
     */
    public function enroll(Course $course)
    {
        $user = auth()->user();

        
        if ($course->isPurchasedBy($user)) {
            return redirect()->back()->with('info', 'Vous êtes déjà inscrit à ce cours.');
        }

        
        if ($course->hasPendingRequestBy($user)) {
            return redirect()->back()->with('info', 'Vous avez déjà une demande en attente pour ce cours.');
        }

       
        $existingRequest = $course->getEnrollmentRequestBy($user);
        if ($existingRequest && $existingRequest->isRejected()) {
            return redirect()->back()->with('error', 'Votre demande pour ce cours a été rejetée précédemment. Contactez l\'administrateur pour plus d\'informations.');
        }

        try {
            DB::beginTransaction();

            // For free courses, auto-approve the enrollment
            if ($course->price == 0) {
                $enrollmentRequest = CourseEnrollmentRequest::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'status' => 'approved',
                    'approved_by' => $user->id, 
                    'approved_at' => now(),
                    'student_message' => 'Inscription gratuite automatique',
                ]);

                DB::commit();
                return redirect()->back()->with('success', 'Inscription réussie à ce cours gratuit !');
            }

            // For paid courses, create a pending enrollment request
            $enrollmentRequest = CourseEnrollmentRequest::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'pending',
                'student_message' => 'Demande d\'inscription au cours payant',
            ]);

            // Send email notification to admins
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new \App\Mail\CourseEnrollmentRequestReceived($enrollmentRequest));
            }

            DB::commit();

            return redirect()->back()->with('success', 'Votre demande d\'inscription a été envoyée avec succès ! Vous recevrez une notification par email une fois que l\'administrateur aura traité votre demande.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de l\'inscription : ' . $e->getMessage());
        }
    }


}
