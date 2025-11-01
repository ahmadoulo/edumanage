<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Recommendation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OpenAIService
{
    protected $apiKey;
    protected $apiUrl = 'https://api.openai.com/v1/chat/completions';
    protected $model = 'gpt-3.5-turbo';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    }

    /**
     * Generate recommendations for a student based on their performance.
     *
     * @param Student $student
     * @param Subject|null $subject
     * @return array
     */
    public function generateRecommendations(Student $student, ?Subject $subject = null): array
    {
        try {
            // Get student performance data
            $performanceData = $this->getStudentPerformanceData($student, $subject);

            // Create prompt for OpenAI
            $prompt = $this->createPrompt($student, $performanceData, $subject);

            // Call OpenAI API
            $response = $this->callOpenAI($prompt);

            // Parse recommendations from response
            return $this->parseRecommendations($response, $student, $subject);
        } catch (\Exception $e) {
            Log::error('Error generating recommendations: ' . $e->getMessage());
            return [
                'error' => true,
                'message' => 'Failed to generate recommendations: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get student performance data.
     *
     * @param Student $student
     * @param Subject|null $subject
     * @return array
     */
    protected function getStudentPerformanceData(Student $student, ?Subject $subject = null): array
    {
        $gradesQuery = Grade::where('student_id', $student->id);

        if ($subject) {
            $gradesQuery->where('subject_id', $subject->id);
        }

        $grades = $gradesQuery->with('subject')->get();

        $performanceData = [];

        foreach ($grades as $grade) {
            $subjectName = $grade->subject->name;

            if (!isset($performanceData[$subjectName])) {
                $performanceData[$subjectName] = [
                    'grades' => [],
                    'average' => 0,
                    'subject_id' => $grade->subject_id
                ];
            }

            $performanceData[$subjectName]['grades'][] = $grade->value;

            // Calculate average
            $performanceData[$subjectName]['average'] = count($performanceData[$subjectName]['grades']) > 0
                ? array_sum($performanceData[$subjectName]['grades']) / count($performanceData[$subjectName]['grades'])
                : 0;
        }

        return $performanceData;
    }

    /**
     * Create prompt for OpenAI.
     *
     * @param Student $student
     * @param array $performanceData
     * @param Subject|null $subject
     * @return string
     */
    protected function createPrompt(Student $student, array $performanceData, ?Subject $subject = null): string
    {
        $prompt = "You are an educational assistant helping to generate personalized learning recommendations for a student. ";
        $prompt .= "The student's name is {$student->first_name} {$student->last_name}. ";

        if ($subject) {
            $prompt .= "I need recommendations specifically for the subject: {$subject->name}. ";

            if (isset($performanceData[$subject->name])) {
                $average = $performanceData[$subject->name]['average'];
                $prompt .= "Their average grade in this subject is {$average}/20. ";
            }
        } else {
            $prompt .= "Here is their performance across different subjects:\n";

            foreach ($performanceData as $subjectName => $data) {
                $prompt .= "- {$subjectName}: Average grade {$data['average']}/20\n";
            }
        }

        $prompt .= "\nBased on this information, please generate 3 specific recommendations in the following format:\n";
        $prompt .= "For each recommendation, provide:\n";
        $prompt .= "1. TYPE: (one of: exercise, video, tutor_meeting, book, online_course)\n";
        $prompt .= "2. TITLE: (a short, descriptive title)\n";
        $prompt .= "3. DESCRIPTION: (a brief description of the recommendation)\n";
        $prompt .= "4. CONTENT: (specific details, such as exercise problems, video links, or meeting suggestions)\n\n";

        $prompt .= "Please format your response as a JSON array with objects containing type, title, description, and content fields.";

        return $prompt;
    }

    /**
     * Call OpenAI API.
     *
     * @param string $prompt
     * @return string
     */
    protected function callOpenAI(string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->apiUrl, [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are an educational assistant that provides specific, actionable recommendations for students based on their academic performance.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.7,
            'max_tokens' => 1000,
        ]);

        if ($response->failed()) {
            Log::error('OpenAI API error: ' . $response->body());
            throw new \Exception('Failed to get response from OpenAI: ' . $response->status());
        }

        $responseData = $response->json();

        if (!isset($responseData['choices'][0]['message']['content'])) {
            throw new \Exception('Invalid response format from OpenAI');
        }

        return $responseData['choices'][0]['message']['content'];
    }

    /**
     * Parse recommendations from OpenAI response.
     *
     * @param string $response
     * @param Student $student
     * @param Subject|null $subject
     * @return array
     */
    protected function parseRecommendations(string $response, Student $student, ?Subject $subject = null): array
    {
        try {
            // Extract JSON from response (in case there's additional text)
            preg_match('/\[.*\]/s', $response, $matches);

            if (empty($matches)) {
                // Try to find JSON objects without the array brackets
                preg_match('/\{.*\}/s', $response, $matches);

                if (empty($matches)) {
                    throw new \Exception('Could not extract JSON from response');
                }

                // Add array brackets
                $jsonStr = '[' . $matches[0] . ']';
            } else {
                $jsonStr = $matches[0];
            }

            $recommendations = json_decode($jsonStr, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON: ' . json_last_error_msg());
            }

            $result = [];

            foreach ($recommendations as $rec) {
                $result[] = [
                    'student_id' => $student->id,
                    'subject_id' => $subject ? $subject->id : ($rec['subject_id'] ?? null),
                    'school_id' => $student->school_id,
                    'school_year_id' => $student->schoolClass->school_year_id ?? null,
                    'type' => $rec['type'] ?? 'exercise',
                    'title' => $rec['title'] ?? 'Recommendation',
                    'description' => $rec['description'] ?? '',
                    'content' => $rec['content'] ?? '',
                    'is_ai_generated' => true,
                    'ai_metadata' => json_encode([
                        'model' => $this->model,
                        'generated_at' => now()->toIso8601String(),
                    ])
                ];
            }

            return $result;
        } catch (\Exception $e) {
            Log::error('Error parsing recommendations: ' . $e->getMessage());
            Log::error('Response: ' . $response);

            // Fallback to manual parsing if JSON parsing fails
            return $this->fallbackParsing($response, $student, $subject);
        }
    }

    /**
     * Fallback parsing method for when JSON parsing fails.
     *
     * @param string $response
     * @param Student $student
     * @param Subject|null $subject
     * @return array
     */
    protected function fallbackParsing(string $response, Student $student, ?Subject $subject = null): array
    {
        $result = [];

        // Split by recommendation
        $parts = preg_split('/Recommendation \d+:|TYPE:|RECOMMENDATION \d+:/i', $response);

        foreach ($parts as $part) {
            if (empty(trim($part))) continue;

            $type = 'exercise';
            if (preg_match('/type:?\s*([a-z_]+)/i', $part, $typeMatch)) {
                $type = strtolower(trim($typeMatch[1]));
            }

            $title = 'Recommendation';
            if (preg_match('/title:?\s*(.+?)(?:\n|$)/i', $part, $titleMatch)) {
                $title = trim($titleMatch[1]);
            }

            $description = '';
            if (preg_match('/description:?\s*(.+?)(?:\n|CONTENT:|$)/is', $part, $descMatch)) {
                $description = trim($descMatch[1]);
            }

            $content = '';
            if (preg_match('/content:?\s*(.+?)(?:\n\n|$)/is', $part, $contentMatch)) {
                $content = trim($contentMatch[1]);
            }

            $result[] = [
                'student_id' => $student->id,
                'subject_id' => $subject ? $subject->id : null,
                'school_id' => $student->school_id,
                'school_year_id' => $student->schoolClass->school_year_id ?? null,
                'type' => $type,
                'title' => $title,
                'description' => $description,
                'content' => $content,
                'is_ai_generated' => true,
                'ai_metadata' => json_encode([
                    'model' => $this->model,
                    'generated_at' => now()->toIso8601String(),
                    'parsing_method' => 'fallback'
                ])
            ];
        }

        return empty($result) ? [
            [
                'student_id' => $student->id,
                'subject_id' => $subject ? $subject->id : null,
                'school_id' => $student->school_id,
                'school_year_id' => $student->schoolClass->school_year_id ?? null,
                'type' => 'exercise',
                'title' => 'Practice Exercises',
                'description' => 'Additional practice exercises to improve your skills.',
                'content' => 'We recommend working on additional practice problems to strengthen your understanding.',
                'is_ai_generated' => true,
                'ai_metadata' => json_encode([
                    'model' => $this->model,
                    'generated_at' => now()->toIso8601String(),
                    'parsing_method' => 'default_fallback'
                ])
            ]
        ] : $result;
    }
}
