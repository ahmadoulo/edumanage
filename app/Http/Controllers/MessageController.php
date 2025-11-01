<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(){
        return view('messages.index');
    }
    public function relatedUsers()
    {
        $authUser = Auth::user()->load('roles');
        $relatedUsers = collect();

        if ($authUser->hasRole('teacher')) {
            $teacher = Teacher::with('classes')->where('user_id', $authUser->id)->first();
            if (!$teacher || $teacher->classes->isEmpty()) {
            return response()->json([
                    'status' => 'error',
                    'message' => 'Aucune classe trouvée pour cet enseignant.'
                ]);

            }

            $students = Student::whereIn('class_id', $teacher->classes->pluck('id'))
                ->with('guardians.user')
                ->get();

            $relatedUsers = $students->flatMap(fn($student) => $student->guardians)
                ->filter() // pour éviter les nulls
                ->unique('id')
                ->values();

        } elseif ($authUser->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $authUser->id)->first();
            if (!$guardian) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Aucun tuteur trouvé.'
                ]);
            }

            $students = $guardian->students()->with('schoolClass.teachers.user')->get();
            if ($students->isEmpty() || $students->first()->schoolClass->teachers->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Aucun enseignant trouvé pour les élèves de cette classe.'
                ]);
            }

            $relatedUsers = $students->flatMap(fn($student) => $student->schoolClass->teachers)
                ->filter()
                ->unique('id')
                ->values();
        }
 
        // Ajouter les messages récents aux utilisateurs
        $relatedUsers = $relatedUsers->map(function ($user) use ($authUser) {
            $conversation = Conversation::between($authUser->id, $user->user_id);

            $lastMessage = $conversation
                ? $conversation->messages()->latest()->first()
                : null;

            $user->last_message = $lastMessage?->body;
            $user->last_message_time = $lastMessage?->created_at;
            $user->conversation = $conversation;

            return $user;
        })->sortByDesc('last_message_time')->values();

        return response()->json([
            'status' => 'success',
            'users' => $relatedUsers,
        ]);
    }


    public function send(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body' => 'required|string|max:1000',
            'sender_id' => 'required|exists:users,id'
        ]);

        $message = Message::create([
            'conversation_id' => $validated['conversation_id'],
            'body' => $validated['body'],
            'sender_id' => $validated['sender_id'],
            'is_read' => false
        ]);

        // Événement si nécessaire
        broadcast(new MessageSent($message, $message->load('conversation.receiver', 'conversation.sender')))->toOthers();

        // Retour JSON correct
        return response()->json([
            'message' => $message,
            'conversation' => $message->load('conversation.receiver', 'conversation.sender'),
            'success' => true
        ]);
    }
}
