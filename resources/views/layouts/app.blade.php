<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EduManage Pro') }} - @yield('title', 'Tableau de bord')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Custom Select2 Styles -->
     <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#6366f1',
                        accent: '#8b5cf6',
                        dark: '#1e293b',
                        light: '#f8fafc'
                    }
                }
            }
        }
    </script>
      <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
      background: #ffffff;
      color: #2c3e50;
      min-height: 100vh;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    header {
      background: linear-gradient(to bottom right, #6366f1, #4f46e5);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }
    
    h1 {
      display: flex;
      align-items: center;
      gap: 15px;
      font-size: 2.2rem;
      margin-bottom: 10px;
      color: white;
    }
    
    .subtitle {
      font-size: 1.1rem;
      opacity: 0.9;
      margin-bottom: 5px;
      color: white;
    }
    
    .content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    
    @media (max-width: 900px) {
      .content {
        grid-template-columns: 1fr;
      }
    }
    
    .control-panel {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border: 1px solid #e0e0e0;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .map-container {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border: 1px solid #e0e0e0;
      overflow: hidden;
      height: 600px;
    }
    
    #map {
      height: 100%;
      width: 100%;
    }
    
    .buttons {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }
    
    .btn {
      padding: 14px 28px;
      background: linear-gradient(to bottom right, #6366f1, #4f46e5);;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s;
      font-size: 1.1em;
      display: flex;
      align-items: center;
      gap: 10px;
      flex: 1;
      min-width: 200px;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
    }
    
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
      background: #2980b9;
    }
    
    .btn:disabled {
      background: #bdc3c7;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
      opacity: 0.7;
    }
    
    .btn-optimize {
      background: #2ecc71;
    }
    
    .btn-optimize:hover {
      background: #27ae60;
      box-shadow: 0 4px 12px rgba(46, 204, 113, 0.4);
    }
    
    .btn-load {
      background: linear-gradient(to bottom right, #6366f1, #4f46e5);;
    }
    
    .progress-container {
      background: #ecf0f1;
      border-radius: 8px;
      padding: 15px;
    }
    
    .progress-bar {
      height: 12px;
      background: #dfe6e9;
      border-radius: 6px;
      margin-top: 10px;
      overflow: hidden;
    }
    
    .progress {
      height: 100%;
      background: linear-gradient(to bottom right, #6366f1, #4f46e5);;
      width: 0%;
      transition: width 0.5s;
      border-radius: 6px;
    }
    
    .status-box {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 10px;
      display: flex;
      flex-direction: column;
      gap: 15px;
      border: 1px solid #e0e0e0;
    }
    
    .status-item {
      padding: 15px;
      background: white;
      border-radius: 8px;
      border: 1px solid #e0e0e0;
    }
    
    .status-title {
      font-size: 1.1em;
      font-weight: 600;
      margin-bottom: 8px;
      color: linear-gradient(to bottom right, #6366f1, #4f46e5);;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .status-content {
      font-size: 1.2em;
      font-weight: 500;
      color: #2c3e50;
    }
    
    .error-message {
      color: #e74c3c;
      font-weight: bold;
      padding: 10px;
      background: rgba(231, 76, 60, 0.1);
      border-radius: 8px;
      border-left: 4px solid #e74c3c;
    }
    
    .waypoints-list {
      max-height: 200px;
      overflow-y: auto;
      padding: 10px;
      background: #f8f9fa;
      border-radius: 8px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      border: 1px solid #e0e0e0;
    }
    
    .waypoint-item {
      padding: 10px;
      background: white;
      border-radius: 6px;
      font-size: 0.95em;
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1px solid #e0e0e0;
    }
    
    .waypoint-index {
      background: #3498db;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: white;
    }
    
    .legend {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      margin-top: 15px;
      padding: 15px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border: 1px solid #e0e0e0;
    }
    
    .legend-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9em;
      color: #2c3e50;
    }
    
    .legend-color {
      width: 20px;
      height: 20px;
      border-radius: 4px;
    }
    
    .legend-start { background: #2ecc71; }
    .legend-waypoint { background: linear-gradient(to bottom right, #6366f1, #4f46e5);; }
    .legend-end { background: #e74c3c; }
    .legend-current { background: #f1c40f; }
    .legend-next { background: #9b59b6; }
    
    .instructions {
      margin-top: 20px;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 10px;
      border: 1px solid #e0e0e0;
    }
    
    .instructions h3 {
      margin-bottom: 10px;
      color: #3498db;
    }
    
    .instructions ul {
      padding-left: 20px;
      line-height: 1.6;
      color: #2c3e50;
    }
    
    .instructions li {
      margin-bottom: 8px;
    }

    /* Style pour les popups */
    .leaflet-popup-content-wrapper {
      border-radius: 8px !important;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
      border: 1px solid #e0e0e0 !important;
    }

    .leaflet-popup-content {
      margin: 10px !important;
    }

        /* Personnalisation de Select2 pour correspondre au design de l'application */
        .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--multiple {
            border-color: rgb(209, 213, 219);
            border-radius: 0.375rem;
            min-height: 38px;
        }

        .select2-container--default .select2-selection--single:focus,
        .select2-container--default .select2-selection--multiple:focus {
            border-color: rgb(59, 130, 246);
            box-shadow: 0 0 0 1px rgb(59, 130, 246);
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: rgb(243, 244, 246);
            border: 1px solid rgb(209, 213, 219);
            border-radius: 0.25rem;
            padding: 2px 8px;
            margin-top: 4px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            margin-right: 5px;
            color: rgb(107, 114, 128);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: rgb(31, 41, 55);
        }

        .select2-dropdown {
            border-color: rgb(209, 213, 219);
            border-radius: 0.375rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: rgb(59, 130, 246);
        }
    </style>
    @yield('styles')

    <style>
        /* Les styles de base sont maintenant gérés par les fichiers CSS externes */
        .active {
            background-color: var(--primary-light);
            border-left: 4px solid var(--primary-color);
            color: var(--primary-color);
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Sidebar transitions */
        .sidebar-expanded {
            width: 18rem;
            /* 288px */
            transition: width 0.3s ease-in-out;
        }

        .sidebar-collapsed {
            width: 5rem;
            /* 80px */
            transition: width 0.3s ease-in-out;
        }

        .sidebar-mobile {
            transform: translateX(0);
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-mobile-hidden {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }

        /* Content transitions */
        @media (min-width: 1024px) {
            .content-expanded {
                margin-left: 5rem;
                transition: margin-left 0.3s ease-in-out;
            }

            .content-full {
                margin-left: 0;
                transition: margin-left 0.3s ease-in-out;
            }

            /* Sidebar width */
            .sidebar-expanded {
                width: 18rem;
                min-width: 18rem;
                max-width: 18rem;
            }

            .sidebar-collapsed {
                width: 5rem;
                min-width: 5rem;
                max-width: 5rem;
            }
        }

        @media (max-width: 1023px) {

            .content-expanded,
            .content-full {
                margin-left: 0;
                transition: margin-left 0.3s ease-in-out;
            }
        }

        /* Text fade transitions */
        .text-fade-in {
            opacity: 1;
            transition: opacity 0.2s ease-in-out 0.1s;
        }

        .text-fade-out {
            opacity: 0;
            transition: opacity 0.1s ease-in-out;
        }  
        #map {
            height: 500px;
            width: 100%;
            border-radius: 0.5rem;
        }

        .transport-card {
            transition: all 0.3s ease;
        }

        .transport-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .transport-card.active {
            border-color: #4f46e5;
            background-color: #f5f3ff;
        }

        .select2-container {
            width: 100% !important;
        }

        .quartiers-select .select2-selection {
            height: 42px;
        }

        .route-line {
            stroke: #4f46e5;
            stroke-width: 3;
            stroke-dasharray: 10, 5;
            fill: none;
        }

        .route-marker {
            fill: #8b5cf6;
            stroke: #fff;
            stroke-width: 2;
        }

        .quartier-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            margin: 2px;
        }

        .position-indicator {
            position: absolute;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #4f46e5;
            border: 2px solid white;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.5);
            transform: translate(-50%, -50%);
            z-index: 100;
        }

        .map-container {
            position: relative;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        .error-message {
            background-color: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
            display: flex;
            align-items: center;
        }

        .request-panel {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-top: 1rem;
            position: relative;
            max-height: 300px;
            overflow-y: auto;
        }

        .request-panel h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .request-panel pre {
            background-color: #1e293b;
            color: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            overflow-x: auto;
        }

        .debug-toggle {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 0.25rem;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            cursor: pointer;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
   
    </style>
</head>

<body class="h-full bg-gray-100 antialiased font-sans text-gray-900 transition-colors duration-300 custom-scrollbar">
    <!-- Overlay for mobile sidebar -->
    <div id="overlay custom-scrollbar"
        class="fixed inset-0 z-40 bg-black bg-opacity-50 hidden transition-opacity duration-300 lg:hidden"></div>

    <div class="flex h-screen custom-scrollbar">
        @include('layouts.sidebar')

        <!-- Main content -->
        <div id="mainContent" class="flex-1 flex flex-col transition-all duration-300 w-full overflow-y-auto custom-scrollbar">
            <!-- Main content area -->
            <main class="flex-1 p-4 sm:p-6 bg-gray-100 animate-fade-in">
                <!-- Subscription Status Alert -->
                <x-subscription-status />

                <!-- Status messages -->
                @if (session('status'))
                    <div
                        class="mb-6 p-4 bg-success-light border-l-4 border-success-color text-success-dark rounded-lg shadow-md animate-slide-in">
                        <div class="flex items-center">
                            <div
                                class="flex-shrink-0 w-8 h-8 rounded-full bg-success-color bg-opacity-20 flex items-center justify-center mr-3">
                                <i class="fas fa-check text-success-color"></i>
                            </div>
                            <p>{{ session('status') }}</p>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-danger-light border-l-4 border-danger-color text-danger-dark rounded-lg shadow-md animate-slide-in">
                        <div class="flex items-center">
                            <div
                                class="flex-shrink-0 w-8 h-8 rounded-full bg-danger-color bg-opacity-20 flex items-center justify-center mr-3">
                                <i class="fas fa-exclamation-triangle text-danger-color"></i>
                            </div>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Page content -->
                <div
                    class="bg-white rounded-xl shadow-card p-4 sm:p-6 transition-all duration-300 hover:shadow-card-hover">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile sidebar toggle button -->
    <button id="toggleSidebar" aria-label="Ouvrir la barre latérale" aria-expanded="false" aria-controls="sidebar"
        class="fixed lg:hidden bottom-6 right-6 z-50 w-14 h-14 rounded-full bg-gradient-to-br from-primary-500 to-secondary-500 text-white shadow-lg flex items-center justify-center hover:shadow-xl hover:scale-105 transition-all duration-300">
        <i class="fas fa-bars text-xl"></i>
    </button>

    <!-- Collapse/Expand sidebar button for desktop -->
    <button id="collapseSidebar" aria-label="Réduire la barre latérale" aria-expanded="true" aria-controls="sidebar"
        class="fixed hidden md:flex lg:flex bottom-6 left-6 z-50 w-10 h-10 rounded-full bg-gradient-to-br from-primary-500 to-secondary-500 text-white shadow-lg items-center justify-center hover:shadow-xl hover:scale-105 transition-all duration-300">
        <i class="fas fa-chevron-left text-sm"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const overlay = document.getElementById('overlay');
            const toggleBtn = document.getElementById('toggleSidebar');
            const collapseBtn = document.getElementById('collapseSidebar');
            const closeBtn = document.getElementById('closeSidebar');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            const sidebarSections = document.querySelectorAll('.sidebar-section-title');
            const sidebarIcons = document.querySelectorAll('.sidebar-icon');

            // State
            let isSidebarCollapsed = false;
            let isMobile = window.innerWidth < 1024;

            // Toggle mobile sidebar
            const toggleMobileSidebar = () => {
                if (isMobile) {
                    const isOpen = !sidebar.classList.contains('sidebar-mobile-hidden');
                    if (isOpen) {
                        sidebar.classList.add('sidebar-mobile-hidden');
                        sidebar.classList.remove('sidebar-mobile');
                    } else {
                        sidebar.classList.remove('sidebar-mobile-hidden');
                        sidebar.classList.add('sidebar-mobile');
                    }
                    overlay.classList.toggle('hidden', isOpen);
                    document.body.classList.toggle('overflow-hidden', !isOpen);
                    toggleBtn.setAttribute('aria-expanded', !isOpen);
                    toggleBtn.innerHTML = !isOpen ? '<i class="fas fa-times text-xl"></i>' :
                        '<i class="fas fa-bars text-xl"></i>';
                }
            };

            // Toggle desktop sidebar collapse
            const toggleSidebarCollapse = () => {
                if (!isMobile) {
                    isSidebarCollapsed = !isSidebarCollapsed;

                    if (isSidebarCollapsed) {
                        sidebar.classList.remove('sidebar-expanded');
                        sidebar.classList.add('sidebar-collapsed');
                        mainContent.classList.add('content-expanded');
                        mainContent.classList.remove('content-full');
                        collapseBtn.innerHTML = '<i class="fas fa-chevron-right text-sm"></i>';
                        collapseBtn.classList.add('left-20');

                        // Fade out text
                        sidebarTexts.forEach(text => {
                            text.classList.remove('text-fade-in');
                            text.classList.add('text-fade-out');
                        });

                        sidebarSections.forEach(section => {
                            section.classList.add('hidden');
                        });

                        // Center icons
                        sidebarIcons.forEach(icon => {
                            icon.classList.add('mx-auto');
                            icon.classList.remove('mr-3');
                        });
                    } else {
                        sidebar.classList.add('sidebar-expanded');
                        sidebar.classList.remove('sidebar-collapsed');
                        mainContent.classList.remove('content-expanded');
                        mainContent.classList.add('content-full');
                        collapseBtn.innerHTML = '<i class="fas fa-chevron-left text-sm"></i>';
                        collapseBtn.classList.remove('left-20');

                        // Fade in text
                        setTimeout(() => {
                            sidebarTexts.forEach(text => {
                                text.classList.add('text-fade-in');
                                text.classList.remove('text-fade-out');
                            });

                            sidebarSections.forEach(section => {
                                section.classList.remove('hidden');
                            });

                            // Restore icon alignment
                            sidebarIcons.forEach(icon => {
                                icon.classList.remove('mx-auto');
                                icon.classList.add('mr-3');
                            });
                        }, 150);
                    }

                    collapseBtn.setAttribute('aria-expanded', !isSidebarCollapsed);
                }
            };

            // Event listeners
            toggleBtn.addEventListener('click', toggleMobileSidebar);
            collapseBtn.addEventListener('click', toggleSidebarCollapse);
            closeBtn.addEventListener('click', toggleMobileSidebar);
            // overlay.addEventListener('click', toggleMobileSidebar);

            document.querySelectorAll('#sidebar a').forEach(link => {
                link.addEventListener('click', () => {
                    if (isMobile) {
                        toggleMobileSidebar();
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', () => {
                const wasDesktop = !isMobile;
                isMobile = window.innerWidth < 1024;

                // If switching between mobile and desktop
                if (wasDesktop !== !isMobile) {
                    if (isMobile) {
                        // Switching to mobile
                        sidebar.classList.remove('sidebar-expanded', 'sidebar-collapsed');
                        sidebar.classList.add('sidebar-mobile-hidden');
                        mainContent.classList.remove('content-expanded', 'content-full', 'lg:ml-72');

                        // Reset text visibility
                        sidebarTexts.forEach(text => {
                            text.classList.add('text-fade-in');
                            text.classList.remove('text-fade-out');
                        });

                        sidebarSections.forEach(section => {
                            section.classList.remove('hidden');
                        });

                        sidebarIcons.forEach(icon => {
                            icon.classList.remove('mx-auto');
                            icon.classList.add('mr-3');
                        });
                    } else {
                        // Switching to desktop
                        sidebar.classList.remove('sidebar-mobile', 'sidebar-mobile-hidden');
                        sidebar.classList.add('sidebar-expanded');
                        mainContent.classList.add('content-full');
                        overlay.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');

                        // Apply collapsed state if it was collapsed before
                        if (isSidebarCollapsed) {
                            toggleSidebarCollapse();
                        }
                    }
                }
            });

            // Initial setup
            if (isMobile) {
                sidebar.classList.add('sidebar-mobile-hidden');
                toggleBtn.setAttribute('aria-expanded', false);
            } else {
                sidebar.classList.add('sidebar-expanded');
                collapseBtn.setAttribute('aria-expanded', true);
                mainContent.classList.remove('content-expanded');
                mainContent.classList.remove('content-full');
            }

            // Add classes to sidebar elements
            document.querySelectorAll('#sidebar .nav-text').forEach(text => {
                text.classList.add('sidebar-text', 'text-fade-in');
            });

            document.querySelectorAll('#sidebar .section-title').forEach(title => {
                title.classList.add('sidebar-section-title');
            });

            document.querySelectorAll('#sidebar .nav-icon').forEach(icon => {
                icon.classList.add('sidebar-icon', 'mr-3');
            });
        });
    </script>
    <script src="{{ asset('js/custom-animations.js') }}"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Custom Select2 Initialization -->
    <script src="{{ asset('js/select2-init.js') }}"></script>
    <!-- Module d'analyse pour l'amélioration des performances -->
    <script src="{{ asset('js/analytics.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "timeOut": "3000",
        };
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @yield('scripts')
</body>

</html>
