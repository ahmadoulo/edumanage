<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notification de transfert d'élève</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4f46e5;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            text-align: center;
            color: #666;
        }
        .info-label {
            font-weight: bold;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-rejected {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .status-completed {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>
            @if($type == 'requested')
                Nouvelle demande de transfert d'élève
            @elseif($type == 'approved')
                Demande de transfert d'élève approuvée
            @elseif($type == 'rejected')
                Demande de transfert d'élève rejetée
            @elseif($type == 'completed')
                Transfert d'élève complété
            @else
                Notification de transfert d'élève
            @endif
        </h1>
    </div>
    
    <div class="content">
        @if($type == 'requested')
            <p>Une nouvelle demande de transfert d'élève a été soumise et nécessite votre attention.</p>
        @elseif($type == 'approved')
            <p>La demande de transfert d'élève a été approuvée. Le transfert peut maintenant être finalisé.</p>
        @elseif($type == 'rejected')
            <p>La demande de transfert d'élève a été rejetée pour la raison suivante :</p>
            <p><em>{{ $studentTransfer->rejection_reason }}</em></p>
        @elseif($type == 'completed')
            <p>Le transfert d'élève a été complété avec succès. L'élève est maintenant inscrit dans sa nouvelle école.</p>
        @endif
        
        <h2>Détails du transfert</h2>
        
        <p>
            <span class="info-label">Statut :</span> 
            <span class="status status-{{ $studentTransfer->status }}">
                @if($studentTransfer->status == 'pending')
                    En attente
                @elseif($studentTransfer->status == 'approved')
                    Approuvé
                @elseif($studentTransfer->status == 'rejected')
                    Rejeté
                @elseif($studentTransfer->status == 'completed')
                    Complété
                @endif
            </span>
        </p>
        
        <p><span class="info-label">Élève :</span> 
            @if($studentTransfer->student)
                {{ $studentTransfer->student->first_name }} {{ $studentTransfer->student->last_name }}
                @if($studentTransfer->student->matricule)
                    (Matricule: {{ $studentTransfer->student->matricule }})
                @endif
            @else
                Information non disponible
            @endif
        </p>
        
        <p><span class="info-label">École d'origine :</span> {{ $studentTransfer->fromSchool->name }}</p>
        <p><span class="info-label">École de destination :</span> {{ $studentTransfer->toSchool->name }}</p>
        
        @if($studentTransfer->reason)
            <p><span class="info-label">Raison du transfert :</span> {{ $studentTransfer->reason }}</p>
        @endif
        
        @if($studentTransfer->created_at)
            <p><span class="info-label">Date de demande :</span> {{ $studentTransfer->created_at->format('d/m/Y H:i') }}</p>
        @endif
        
        @if($studentTransfer->approved_at)
            <p><span class="info-label">Date d'approbation :</span> {{ $studentTransfer->approved_at->format('d/m/Y H:i') }}</p>
        @endif
        
        @if($studentTransfer->completed_at)
            <p><span class="info-label">Date de complétion :</span> {{ $studentTransfer->completed_at->format('d/m/Y H:i') }}</p>
        @endif
        
        <p>
            <a href="{{ route('student_transfers.show', $studentTransfer->id) }}" class="button">Voir les détails du transfert</a>
        </p>
    </div>
    
    <div class="footer">
        <p>Ce message a été envoyé automatiquement par le système de gestion scolaire. Veuillez ne pas répondre à cet email.</p>
    </div>
</body>
</html>
