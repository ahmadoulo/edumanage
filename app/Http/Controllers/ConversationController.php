<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    public function store(Request $request)
    {
        try {
            $authUser = Auth::user()->load('roles');
            $relatedUsers = collect();

            if ($authUser->hasRole('teacher')) {
                $teacher = Teacher::with('classes')->where('user_id', $authUser->id)->first();
                if (!$teacher || $teacher->classes->isEmpty()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'No class found for this teacher.'
                    ]);
                }
                $students = Student::whereIn('class_id', $teacher->classes->pluck('id'))
                    ->with('guardians.user')
                    ->get();
                    
                $relatedUsers = $students->flatMap(fn($student) => $student->guardians)
                    ->unique('id')
                    ->values();
            } elseif ($authUser->hasRole('guardian')) {
                $guardian = Guardian::where('user_id', $authUser->id)->first();
                $students = $guardian->students()->with('schoolClass.teachers.user')->get();
                if (!$students || $students->schoolClass->isEmpty() || $students->schoolClass->teachers->isEmpty()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'No teachers found for the students in this class.'
                    ]);
                }
                $relatedUsers = $students->flatMap(fn($student) => $student->schoolClass->teachers)
                    ->unique('id')
                    ->values();
            }

            $relatedUsers = $relatedUsers->map(function ($user) use ($authUser) {
                $conversation = Conversation::between($authUser->id, $user->user_id);

                $lastMessage = $conversation
                    ? $conversation->messages()->latest()->first()
                    : null;

                $user->last_message = $lastMessage?->body;
                $user->last_message_time = $lastMessage?->created_at;
                $user->conversation = $conversation;

                return $user;
            })
                ->sortByDesc(fn($user) => $user->last_message_time)
                ->values();

            // Créer ou retrouver la conversation
            $conversation = Conversation::where(function ($query) use ($request) {
                $query->where('sender_id', $request->sender_id)
                    ->where('receiver_id', $request->receiver_id);
            })->orWhere(function ($query) use ($request) {
                $query->where('sender_id', $request->receiver_id)
                    ->where('receiver_id', $request->sender_id);
            })->first();

            if (!$conversation) {
                $conversation = Conversation::create([
                    'sender_id' => $request->sender_id,
                    'receiver_id' => $request->receiver_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'conversation' => $conversation->load("messages", "sender", "receiver"),
                'message' => 'Conversation created or found successfully',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTrace(),
            ], 500);
        }
    }

}
