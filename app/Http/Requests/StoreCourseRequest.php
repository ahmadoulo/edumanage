<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Vérifier que l'utilisateur est connecté et a le rôle d'enseignant
        return auth()->check() && auth()->user()->hasRole('teacher');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0|max:999999.99',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            
            // Contenu du cours (optionnel pour le moment)
            'contents' => 'sometimes|array|min:1',
            'contents.*.type' => 'required|in:video,document',
            'contents.*.file' => [
                'required',
                'file',
                function ($attribute, $value, $fail) {
                    if (!$value) return; // Si pas de fichier, on continue
                    
                    $index = explode('.', $attribute)[1];
                    $type = $this->input("contents.{$index}.type");
                    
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
            'contents.*.duration' => 'nullable|integer|min:0',
            'contents.*.is_preview' => 'nullable|boolean',
            'contents.*.position' => 'required|integer|min:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre du cours est obligatoire.',
            'title.min' => 'Le titre doit contenir au moins 3 caractères.',
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.required' => 'La description du cours est obligatoire.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'price.required' => 'Le prix du cours est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'price.max' => 'Le prix ne peut pas dépasser 999,999.99.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'thumbnail.image' => 'L\'image de couverture doit être une image.',
            'thumbnail.mimes' => 'L\'image doit être de type: jpeg, png, jpg, gif.',
            'thumbnail.max' => 'L\'image ne doit pas dépasser 2MB.',
            'contents.min' => 'Au moins un contenu de cours est requis si vous choisissez d\'ajouter du contenu.',
            'contents.*.type.required' => 'Le type de contenu est obligatoire.',
            'contents.*.type.in' => 'Le type de contenu doit être "video" ou "document".',
            'contents.*.file.required' => 'Le fichier est obligatoire.',
            'contents.*.duration.integer' => 'La durée doit être un nombre entier.',
            'contents.*.duration.min' => 'La durée ne peut pas être négative.',
            'contents.*.position.required' => 'La position est obligatoire.',
            'contents.*.position.integer' => 'La position doit être un nombre entier.',
            'contents.*.position.min' => 'La position doit être au minimum 1.',
        ];
    }
}
