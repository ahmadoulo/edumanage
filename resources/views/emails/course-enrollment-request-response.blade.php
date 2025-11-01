<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réponse à votre demande d'inscription</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .header.approved { background-color: #10b981; }
        .header.rejected { background-color: #ef4444; }
        .content { background-color: #f8fafc; padding: 30px; border-radius: 0 0 8px 8px; }
        .course-info { background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3b82f6; }
        .status-info { background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .status-info.approved { border-left: 4px solid #10b981; }
        .status-info.rejected { border-left: 4px solid #ef4444; }
        .button { display: inline-block; padding: 12px 24px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 6px; margin: 10px 5px; }
        .button:hover { background-color: #2563eb; }
        .button.success { background-color: #10b981; }
        .button.success:hover { background-color: #059669; }
        .message { background-color: #fffbeb; border: 1px solid #fbbf24; padding: 15px; border-radius: 6px; margin: 20px 0; }
        .success-message { background-color: #f0fdf4; border: 1px solid #22c55e; color: #15803d; }
        .error-message { background-color: #fef2f2; border: 1px solid #ef4444; color: #dc2626; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $isApproved ? 'approved' : 'rejected' }}">
            @if($isApproved)
                <h1>🎉 Demande Approuvée!</h1>
                <p>Félicitations ! Votre inscription a été acceptée</p>
            @else
                <h1>❌ Demande Rejetée</h1>
                <p>Votre demande d'inscription n'a pas été acceptée</p>
            @endif
        </div>
        
        <div class="content">
            <p>Bonjour {{ $student->name }},</p>
            
            @if($isApproved)
                <p>Nous avons le plaisir de vous informer que votre demande d'inscription au cours suivant a été <strong>approuvée</strong> :</p>
            @else
                <p>Nous regrettons de vous informer que votre demande d'inscription au cours suivant a été <strong>rejetée</strong> :</p>
            @endif
            
            <div class="course-info">
                <h3>📖 Cours concerné</h3>
                <p><strong>Titre :</strong> {{ $course->title }}</p>
                <p><strong>Prix :</strong> {{ $course->price == 0 ? 'Gratuit' : $course->price . ' DH' }}</p>
                <p><strong>Professeur :</strong> {{ $course->teacher->name }}</p>
                <p><strong>Catégorie :</strong> {{ $course->category->name }}</p>
            </div>
            
            <div class="status-info {{ $isApproved ? 'approved' : 'rejected' }}">
                <h3>📋 Détails de la réponse</h3>
                <p><strong>Statut :</strong> 
                    @if($isApproved)
                        <span style="color: #10b981; font-weight: bold;">✅ Approuvée</span>
                    @else
                        <span style="color: #ef4444; font-weight: bold;">❌ Rejetée</span>
                    @endif
                </p>
                <p><strong>Date de réponse :</strong> {{ $enrollmentRequest->approved_at ? $enrollmentRequest->approved_at->format('d/m/Y à H:i') : $enrollmentRequest->rejected_at->format('d/m/Y à H:i') }}</p>
                @if($enrollmentRequest->approver)
                    <p><strong>Répondu par :</strong> {{ $enrollmentRequest->approver->name }}</p>
                @endif
            </div>
            
            @if($enrollmentRequest->admin_message)
            <div class="message {{ $isApproved ? 'success-message' : 'error-message' }}">
                <h4>💬 Message de l'administrateur :</h4>
                <p>{{ $enrollmentRequest->admin_message }}</p>
            </div>
            @endif
            
            @if($isApproved)
                <div style="text-align: center; margin: 30px 0;">
                    <p><strong>🎯 Vous pouvez maintenant accéder au cours !</strong></p>
                    <a href="{{ route('courses.view', $course) }}" class="button success">
                        Accéder au cours
                    </a>
                    <a href="{{ route('courses.browse') }}" class="button">
                        Parcourir d'autres cours
                    </a>
                </div>
                
                <div class="message success-message">
                    <h4>🎓 Prochaines étapes :</h4>
                    <ul>
                        <li>Accédez au contenu du cours via le lien ci-dessus</li>
                        <li>Suivez les vidéos et téléchargez les documents</li>
                        <li>Contactez votre professeur si vous avez des questions</li>
                    </ul>
                </div>
            @else
                <div style="text-align: center; margin: 30px 0;">
                    <p>Vous pouvez continuer à parcourir nos autres cours disponibles.</p>
                    <a href="{{ route('courses.browse') }}" class="button">
                        Parcourir les cours
                    </a>
                </div>
            @endif
            
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;">
            
            <p style="color: #6b7280; font-size: 14px;">
                Si vous avez des questions concernant cette décision, n'hésitez pas à nous contacter.
                <br>
                Merci de votre intérêt pour notre plateforme d'apprentissage.
            </p>
        </div>
    </div>
</body>
</html> 