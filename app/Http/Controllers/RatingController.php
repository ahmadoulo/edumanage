<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RatingController extends Controller
{
    /**
     * Store a new rating for a course.
     */
    public function store(Request $request, Course $course)
    {
        $user = Auth::user();
        
        // Check if user has purchased or is enrolled in the course
        if (!$course->isPurchasedBy($user)) {
            return redirect()->back()->with('error', 'Seuls les acheteurs peuvent évaluer ce cours.');
        }
        
        // Check if user already rated this course
        $existingRating = Rating::where('user_id', $user->id)
                               ->where('course_id', $course->id)
                               ->first();
                               
        if ($existingRating) {
            return redirect()->back()->with('error', 'Vous avez déjà évalué ce cours. Vous pouvez modifier votre évaluation.');
        }
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);
        
        Rating::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);
        
        return redirect()->back()->with('success', 'Votre évaluation a été ajoutée avec succès!');
    }
    
    /**
     * Update an existing rating.
     */
    public function update(Request $request, Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user owns this rating
        if ($rating->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez modifier que votre propre évaluation.');
        }
        
        // Check if user still has access to the course
        if (!$course->isPurchasedBy($user)) {
            return redirect()->back()->with('error', 'Seuls les acheteurs peuvent évaluer ce cours.');
        }
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);
        
        $rating->update([
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);
        
        return redirect()->back()->with('success', 'Votre évaluation a été mise à jour avec succès!');
    }
    
    /**
     * Delete a rating.
     */
    public function destroy(Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user owns this rating
        if ($rating->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez supprimer que votre propre évaluation.');
        }
        
        $rating->delete();
        
        return redirect()->back()->with('success', 'Votre évaluation a été supprimée avec succès!');
    }
    
    /**
     * Show the rating form for editing.
     */
    public function edit(Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user owns this rating
        if ($rating->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez modifier que votre propre évaluation.');
        }
        
        return view('courses.edit-rating', compact('course', 'rating'));
    }
    
    /**
     * Add teacher response to a rating.
     */
    public function addTeacherResponse(Request $request, Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user is the course teacher
        if ($course->teacher_id !== $user->id) {
            return redirect()->back()->with('error', 'Seul l\'enseignant du cours peut répondre aux évaluations.');
        }
        
        $request->validate([
            'teacher_response' => 'required|string|max:1000'
        ]);
        
        $rating->update([
            'teacher_response' => $request->teacher_response
        ]);
        
        return redirect()->back()->with('success', 'Votre réponse a été ajoutée avec succès!');
    }
    
    /**
     * Update teacher response to a rating.
     */
    public function updateTeacherResponse(Request $request, Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user is the course teacher
        if ($course->teacher_id !== $user->id) {
            return redirect()->back()->with('error', 'Seul l\'enseignant du cours peut modifier sa réponse.');
        }
        
        $request->validate([
            'teacher_response' => 'required|string|max:1000'
        ]);
        
        $rating->update([
            'teacher_response' => $request->teacher_response
        ]);
        
        return redirect()->back()->with('success', 'Votre réponse a été mise à jour avec succès!');
    }
    
    /**
     * Delete teacher response.
     */
    public function deleteTeacherResponse(Course $course, Rating $rating)
    {
        $user = Auth::user();
        
        // Check if user is the course teacher
        if ($course->teacher_id !== $user->id) {
            return redirect()->back()->with('error', 'Seul l\'enseignant du cours peut supprimer sa réponse.');
        }
        
        $rating->update([
            'teacher_response' => null
        ]);
        
        return redirect()->back()->with('success', 'Votre réponse a été supprimée avec succès!');
    }
} 