<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Scolaire - {{ $bulletin->student->first_name }} {{ $bulletin->student->last_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4a5568;
            padding-bottom: 20px;
        }
        .school-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .school-address {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }
        .bulletin-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .student-details, .bulletin-details {
            width: 48%;
        }
        .info-label {
            font-weight: bold;
            margin-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .grade-good {
            color: #22c55e;
            font-weight: bold;
        }
        .grade-average {
            color: #3b82f6;
            font-weight: bold;
        }
        .grade-warning {
            color: #eab308;
            font-weight: bold;
        }
        .grade-poor {
            color: #ef4444;
            font-weight: bold;
        }
        .average-row {
            font-weight: bold;
            background-color: #f8fafc;
        }
        .comments-section {
            margin-top: 30px;
        }
        .comment-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9fafb;
        }
        .comment-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #4a5568;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        .signature-box {
            width: 30%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            margin-bottom: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">École Exemple</div>
        <div class="school-address">123 Rue de l'Éducation, 75000 Paris</div>
        <div class="bulletin-title">BULLETIN SCOLAIRE</div>
    </div>

    <div class="student-info">
        <div class="student-details">
            <p><span class="info-label">Élève:</span> {{ $bulletin->student->first_name }} {{ $bulletin->student->last_name }}</p>
            <p><span class="info-label">Classe:</span> {{ $bulletin->schoolClass->name }}</p>
            <p><span class="info-label">Année Scolaire:</span> {{ $bulletin->academic_year }}</p>
        </div>
        <div class="bulletin-details">
            <p><span class="info-label">Trimestre:</span> 
                {{ $bulletin->term == 'First' ? 'Premier Trimestre' : 
                   ($bulletin->term == 'Second' ? 'Deuxième Trimestre' : 
                   ($bulletin->term == 'Third' ? 'Troisième Trimestre' : 'Bulletin Annuel')) }}
            </p>
            <p><span class="info-label">Date d'émission:</span> {{ $bulletin->issue_date->format('d/m/Y') }}</p>
            @if($bulletin->rank)
                <p><span class="info-label">Rang:</span> {{ $bulletin->rank }}</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note /20</th>
                <th>Coefficient</th>
                <th>Note Pondérée</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bulletin->details as $detail)
                <tr>
                    <td>{{ $detail->subject->name }}</td>
                    <td>
                        @php
                            $gradeValue = $detail->grade;
                            $gradeClass = $gradeValue >= 14 ? 'grade-good' :
                                        ($gradeValue >= 10 ? 'grade-average' :
                                        ($gradeValue >= 8 ? 'grade-warning' : 'grade-poor'));
                        @endphp
                        <span class="{{ $gradeClass }}">{{ number_format($gradeValue, 2) }}</span>
                    </td>
                    <td>{{ $detail->coefficient }}</td>
                    <td>{{ number_format($detail->weighted_grade, 2) }}</td>
                    <td>{{ $detail->teacher_comment ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="average-row">
                <td colspan="3">Moyenne Générale</td>
                <td>
                    @php
                        $averageValue = $bulletin->average;
                        $averageClass = $averageValue >= 14 ? 'grade-good' :
                                    ($averageValue >= 10 ? 'grade-average' :
                                    ($averageValue >= 8 ? 'grade-warning' : 'grade-poor'));
                    @endphp
                    <span class="{{ $averageClass }}">{{ number_format($averageValue, 2) }}</span>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="comments-section">
        @if($bulletin->teacher_comment)
            <div class="comment-box">
                <div class="comment-title">Commentaire du Professeur Principal</div>
                <p>{{ $bulletin->teacher_comment }}</p>
            </div>
        @endif

        @if($bulletin->principal_comment)
            <div class="comment-box">
                <div class="comment-title">Commentaire du Directeur</div>
                <p>{{ $bulletin->principal_comment }}</p>
            </div>
        @endif

        @if($bulletin->ai_comment)
            <div class="comment-box">
                <div class="comment-title">Recommandations</div>
                <p>{{ $bulletin->ai_comment }}</p>
            </div>
        @endif
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div>Professeur Principal</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div>Directeur</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div>Parent/Tuteur</div>
        </div>
    </div>

    <div class="footer">
        <p>Ce bulletin est un document officiel. Toute modification non autorisée est strictement interdite.</p>
        <p>© {{ date('Y') }} École Exemple - Tous droits réservés</p>
    </div>
</body>
</html>
