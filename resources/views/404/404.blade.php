@extends('layouts.app')

@section('title', 'Page non trouvée')

@section('content')
    <div class="flex-1 p-6 md:p-10">
        <div class="bg-white rounded-lg shadow-sm p-8 max-w-4xl mx-auto">
            <div class="flex flex-col items-center justify-center text-center">
                <div class="relative mb-6">
                    <div class=" text-5xl font-bold text-primary-600 leading-none">404</div>

                </div>

                <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $error ?? 'Page non trouve' }}</h2>
                <p class="text-gray-600 mb-8 max-w-md">
                    Désolé, la page que vous recherchez n'existe pas ou a été déplacée. Veuillez vérifier l'URL ou retourner
                    à la page d'accueil.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ url()->previous() }}"
                        class="px-6 py-3 bg-primary-600 text-white font-medium rounded-md hover:bg-primary-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                        Retour en arrière
                    </a>

                </div>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-500 text-sm">
            EduManage Pro &copy; 2025. Tous droits réservés.
        </div>
    </div>
@endsection
