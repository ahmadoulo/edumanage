<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvelle demande d'inscription</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #3b82f6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background-color: #f8fafc; padding: 30px; border-radius: 0 0 8px 8px; }
        .student-info { background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3b82f6; }
        .course-info { background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #10b981; }
        .button { display: inline-block; padding: 12px 24px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 6px; margin: 10px 5px; }
        .button:hover { background-color: #2563eb; }
        .button.approve { background-color: #10b981; }
        .button.approve:hover { background-color: #059669; }
        .button.reject { background-color: #ef4444; }
        .button.reject:hover { background-color: #dc2626; }
        .message { background-color: #fffbeb; border: 1px solid #fbbf24; padding: 15px; border-radius: 6px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Nouvelle Demande d'Inscription</h1>
            <p>Un étudiant souhaite s'inscrire à un cours</p>
        </div>
        
        <div class="content">
            <p>Bonjour,</p>
            
            <p>Vous avez reçu une nouvelle demande d'inscription pour le cours suivant :</p>
            
            <div class="course-info">
                <h3>📖 Informations du cours</h3>
                <p><strong>Titre :</strong> {{ $course->title }}</p>
                <p><strong>Prix :</strong> {{ $course->price == 0 ? 'Gratuit' : $course->price . ' DH' }}</p>
                <p><strong>Professeur :</strong> {{ $course->teacher->name }}</p>
                <p><strong>Catégorie :</strong> {{ $course->category->name }}</p>
            </div>
            
            <div class="student-info">
                <h3>👤 Informations de l'étudiant</h3>
                <p><strong>Nom :</strong> {{ $student->name }}</p>
                <p><strong>Email :</strong> {{ $student->email }}</p>
                <p><strong>Date de la demande :</strong> {{ $enrollmentRequest->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            
            @if($enrollmentRequest->student_message)
            <div class="message">
                <h4>💬 Message de l'étudiant :</h4>
                <p>{{ $enrollmentRequest->student_message }}</p>
            </div>
            @endif
            
            <div style="text-align: center; margin: 30px 0;">
                <p><strong>Actions disponibles :</strong></p>
                <a href="{{ route('admin.course-enrollment-requests.show', $enrollmentRequest) }}" class="button">
                    Voir la demande
                </a>
                <a href="{{ route('admin.course-enrollment-requests.approve', $enrollmentRequest) }}" class="button approve">
                    ✅ Approuver
                </a>
                <a href="{{ route('admin.course-enrollment-requests.reject', $enrollmentRequest) }}" class="button reject">
                    ❌ Rejeter
                </a>
            </div>
            
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;">
            
            <p style="color: #6b7280; font-size: 14px;">
                Vous recevez cet email car vous êtes administrateur du système.
                <br>
                Pour gérer toutes les demandes d'inscription, visitez votre <a href="{{ route('admin.course-enrollment-requests.index') }}">panneau d'administration</a>.
            </p>
        </div>
    </div>
</body>
</html> 