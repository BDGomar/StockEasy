<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tableau de bord Vendeur</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="msapplication-TileImage" content="{{ asset('favicon-192x192.png') }}">
    <meta name="msapplication-TileColor" content="#ff6b35">
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#ff6b35">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="EasyStock">
    <meta name="application-name" content="EasyStock">
    <meta name="msapplication-TileColor" content="#ff6b35">
    <meta name="msapplication-config" content="{{ asset('browserconfig.xml') }}">
    
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}">

    <style>
        @tailwind base;
        @tailwind components;
        @tailwind utilities;

        /* Assurez-vous que le body et html prennent toute la hauteur */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden; /* Empêche le scroll global */
        }
        
        body {
            padding-top: 70px; /* Compenser la navbar fixe */
            background-color: rgb(176, 106, 106) !important;
        }
        #credits{
            background: #dc3545;
        }
        #inventory{
            background:rgb(105, 13, 227);
        }
        #product-return{
            background: #ff9800;
        }
        #invoice-edit{
            background: #9c27b0;
        }
        #journal{
            background-color: cadetblue;
        }
        #bilan{
            background-color: burlywood;
        }
        #stat{
            background-color: rgb(22, 18, 233);
        }
        #cat{
            background: rgb(163, 131, 195);
        }
        #invoices{
            background: #28a745;
        }
        #credits{
            background: #dc3545;
        }
        /* Styles pour la barre de navigation */
        .navbar-dashboard {
            height: 70px;
            background-color:rgb(94, 156, 218);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 1000;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .navbar-brand {
            color: brown !important;
            font-weight: bold;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 24px;
        }
        
        .navbar-nav .nav-link {
            color: #333 !important;
            font-weight: 500;
        }
        
        .navbar-nav .nav-link:hover {
            color: #007bff !important;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .dropdown-item {
            color: #333;
            padding: 10px 20px;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #007bff;
        }

        /* Conteneur principal du dashboard */
        .dashboard-container {
            height: 100vh; /* Hauteur de la fenêtre d'affichage moins la navbar */
            display: flex;
            flex-direction: column;
            background: rgba(55, 55, 55);
            margin-top: 0;
            overflow: hidden; /* Empêche le scroll sur le conteneur principal */
        }

        /* Assurez-vous que la ligne prend toute la hauteur du conteneur */
        .row {
            flex: 1; /* Remplit l'espace restant dans le conteneur */
            display: flex;
            background-color: #9a7c37;
            height: 100%; /* Force la hauteur complète */
            overflow: hidden; /* Empêche le scroll sur la ligne */
        }

        /* La barre latérale prend toute la hauteur disponible */
        .sidebar {
            width: 200px; /* Largeur de la barre latérale */
            flex-direction: column;
            height: calc(100vh - 70px); /* Hauteur complète moins la navbar */
            background-color: rgb(178, 226, 202) !important;
            padding: 1rem;
            border-top: 5px solid #7ec8e8;
            border-right: 1px solid #dee2e6; /* Bordure droite pour séparation */
            position: fixed !important; /* Sidebar fixe avec !important */
            left: 0 !important;
            top: 70px !important; /* Position sous la navbar */
            z-index: 9999 !important; /* Au-dessus du contenu */
            overflow-y: auto; /* Scroll vertical si nécessaire */
            transform: translateZ(0); /* Force l'accélération matérielle */
        }

        /* Conteneur des boutons */
        .button-container {
            display: flex;
            flex-direction: row; /* Disposition en ligne pour les groupes de boutons */
            height: auto; /* Hauteur automatique pour s'adapter au contenu */
            margin-left: 5px !important;
            gap: 0.8rem; /* Espacement augmenté entre les groupes */
            flex-wrap: wrap; /* Permet le retour à la ligne si nécessaire */
            justify-content: space-between; /* Répartit l'espace entre les groupes */
        }
        #gauche{
            background: rgba(55, 55, 55);
        }

        /* Chaque groupe de boutons est affiché en colonne */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 0.8rem; /* Espacement augmenté entre les boutons */
            flex: 1; /* Chaque groupe prend une largeur égale */
            min-width: 0; /* Permet la réduction de largeur */
            margin-bottom: 0.5rem; /* Espacement en bas de chaque groupe */
        }

        /* Style pour les boutons carrés */
        .btn-square {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 75px; /* Largeur légèrement réduite pour plus d'espace */
            height: 75px; /* Hauteur légèrement réduite pour plus d'espace */
            background-color: #f1f3f5; /* Couleur de fond du bouton */
            color: #fffefe; /* Couleur du texte */
            border: none;
            border-radius: 8px; /* Bordure arrondie si désiré */
            font-size: 0.75rem; /* Taille du texte légèrement réduite */
            font-weight: bold;
            text-align: center;
            padding: 4px; /* Padding réduit */
            transition: background-color 0.5s, transform 0.9s; /* Transition pour l'effet au survol */
            margin-bottom: 0; /* Supprime la marge bottom car gap s'en charge */
        }

        /* Style pour les icônes */
        .icon {
            width: 2rem; /* Largeur réduite de l'icône */
            height: 2rem; /* Hauteur réduite de l'icône */
            margin-bottom: 5px; /* Espacement entre l'icône et le texte */
            font-size: 1.2rem; /* Taille de l'icône */
        }
        .btn-square:hover {
            background-color: #007bff; /* Couleur du bouton au survol */
            transform: scale(1.05); /* Effet de zoom léger au survol */
        }
        /* Style pour le texte du bouton */
        .btn-square span {
            display: flexbox;
             /* Espacement entre l'icône et le texte */
        }

        /* Le contenu principal prend tout l'espace restant */
        .main-content {
            display: flex;
            flex-direction: column;
            flex: 1; /* Remplit l'espace restant */
            padding: 2rem;
            background-color: #f1cd8f; /* Couleur de fond pour le contenu principal */
            border-left: 1px solid #dee2e6; /* Bordure gauche pour séparation */
            margin-left: 200px; /* Compenser la sidebar fixe */
            width: calc(100% - 200px); /* Largeur complète moins la sidebar */
            min-width: calc(100% - 200px); /* Largeur minimale pour éviter le chevauchement */
            height: calc(100vh - 70px); /* Hauteur complète moins la navbar */
            max-height: calc(100vh - 70px); /* Hauteur maximale fixe */
            overflow-y: auto; /* Scroll vertical pour le contenu principal */
            overflow-x: auto; /* Scroll horizontal si nécessaire */
            position: relative; /* Position relative pour le contenu */
            z-index: 1; /* Z-index inférieur à la sidebar mais au-dessus du contenu normal */
            /* S'assurer que le scroll fonctionne correctement */
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
        }
        
        /* Styles spécifiques pour le contenu des débiteurs */
        .main-content .debtors-container {
            /* S'assurer que le contenu des débiteurs ne bloque pas le scroll */
            position: static !important;
            z-index: auto !important;
            overflow: visible !important;
            height: auto !important;
            max-height: none !important;
        }
        #photo{
            width: 100%;
            height: 110px;
            object-fit: cover;
            margin-bottom: 50px;
        }
        #entré{
            background-color: rgb(18, 207, 87);
        }
        #sortie{
            background-color: brown;
        }
        #stock{
            background-color: #50bbec;
        }
        #journal{
            background-color: #FFC107
        }
        #client{
            background-color: #3F51B5
        }
        #journal{
            background-color: cadetblue;
        }
        #bilan{
            background-color: burlywood;
        }
        #stat{
            background-color: rgb(22, 18, 233);
        }
        #cat{
            background: rgb(163, 131, 195);
        }
        #invoices{
            background: #28a745;
        }
        #reference{
            background: #17a2b8;
        }
        .bg-light {
    background-color: white !important; /* Remplacez par la couleur désirée */
}

/* Protection spécifique pour le bouton Client */
#client {
    background-color: #3F51B5 !important;
}
#board{
    text-align: center;
    margin-bottom: 30px;
    margin-top: 20px;
    font-weight: bold;
}
#menu{
    margin-top: -35px;

}
#gauche{
    background-color: rgba(234, 241, 241, 0.978) !important;
}
    #main-content{
    background-color: rgb(5, 57, 78) ;
}

/* Styles minimaux pour le dashboard - pas de forçage */
#main-content .table-container {
    margin: 20px 0;
}

#main-content .dataTables_wrapper {
    margin: 20px 0;
}

/* Styles pour credit-payment */
.credit-payment-container {
    padding: 20px;
    background-color: #f5f5f5;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.credit-payment-container .main-container {
    max-width: 1000px;
    margin: 0 auto;
    background: white;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
}

.credit-payment-container .header-section {
    background: #0078d4;
    color: white;
    padding: 15px 20px;
    border-bottom: 1px solid #005a9e;
}

.credit-payment-container .header-section h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.credit-payment-container .search-section, 
.credit-payment-container .invoices-section, 
.credit-payment-container .payment-section {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.credit-payment-container .search-section {
    background: #f8f9fa;
}

.credit-payment-container .invoices-section h4, 
.credit-payment-container .payment-section h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 16px;
    font-weight: 600;
}

.credit-payment-container .form-group {
    margin-bottom: 15px;
}

.credit-payment-container .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.credit-payment-container .form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
    background: white;
}

.credit-payment-container .form-control:focus {
    border-color: #0078d4;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0,120,212,0.2);
}

.credit-payment-container .form-control[readonly] {
    background-color: #f5f5f5;
    color: #666;
}

.credit-payment-container .search-info {
    background: #e3f2fd;
    padding: 10px;
    border-radius: 3px;
    font-size: 13px;
    color: #1976d2;
    display: flex;
    align-items: center;
    gap: 8px;
}

.credit-payment-container .table-container {
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.credit-payment-container .invoices-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.credit-payment-container .invoices-table th {
    background: #f5f5f5;
    color: #333;
    font-weight: 600;
    padding: 12px 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

.credit-payment-container .invoices-table td {
    padding: 10px 8px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.credit-payment-container .invoices-table tr:hover {
    background-color: #f8f9fa;
}

.credit-payment-container .invoices-table tr:last-child td {
    border-bottom: none;
}

.credit-payment-container .form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.credit-payment-container .form-row .form-group {
    flex: 1;
    margin-bottom: 0;
}

.credit-payment-container .checkbox-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.credit-payment-container .checkbox-group input[type="checkbox"] {
    width: auto;
    margin: 0;
}

.credit-payment-container .checkbox-group label {
    margin: 0;
    font-weight: normal;
}

.credit-payment-container .button-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e0e0e0;
}

.credit-payment-container .btn {
    padding: 10px 20px;
    border: 1px solid #ccc;
    border-radius: 3px;
    background: white;
    color: #333;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    transition: all 0.2s;
}

.credit-payment-container .btn:hover {
    background: #f5f5f5;
}

.credit-payment-container .btn-primary {
    background: #0078d4;
    color: white;
    border-color: #0078d4;
}

.credit-payment-container .btn-primary:hover {
    background: #106ebe;
}

.credit-payment-container .btn-secondary {
    background: #6c757d;
    color: white;
    border-color: #6c757d;
}

.credit-payment-container .btn-secondary:hover {
    background: #5a6268;
}

.credit-payment-container .btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.credit-payment-container .btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

/* Amélioration pour les écrans plus petits */
@media (max-width: 1200px) {
    .sidebar {
        width: 180px; /* Réduire légèrement la sidebar */
    }
    
    .main-content {
        margin-left: 180px;
        width: calc(100% - 180px);
        min-width: calc(100% - 180px);
    }
    
    .btn-square {
        width: 70px; /* Boutons encore plus petits */
        height: 70px;
        font-size: 0.7rem;
    }
    
    .button-container {
        gap: 0.6rem; /* Espacement réduit entre les groupes */
    }
    
    .button-group {
        gap: 0.6rem; /* Espacement réduit entre les boutons */
    }
}

@media (max-width: 1000px) {
    .sidebar {
        width: 160px; /* Sidebar encore plus petite */
    }
    
    .main-content {
        margin-left: 160px;
        width: calc(100% - 160px);
        min-width: calc(100% - 160px);
    }
    
    .btn-square {
        width: 65px; /* Boutons très compacts */
        height: 65px;
        font-size: 0.65rem;
    }
    
    .button-container {
        gap: 0.4rem;
    }
    
    .button-group {
        gap: 0.4rem;
    }
}
    </style>
</head>
<body>
    <!-- Navigation avec utilisateur connecté -->
    <nav class="navbar navbar-expand-md navbar-light navbar-dashboard">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">EasyStock - Vendeur</a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                <ul class="navbar-nav mr-auto">

                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ml-auto">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar fixe -->
        <div class="sidebar" id="gauche">
            <h3 id="board">Tableau de bord</h3>
            <img src="{{ asset('images/EasyLogo.png') }}" alt="Logo" id="photo"><br><br>

            <div class="button-container" id="menu">
                <!-- Group 1 (left) -->
                <div class="button-group">
                
                    <button class="btn-square" onclick="loadContent('stock')" id="stock">
                        <i class="fa-solid fa-box icon"></i>
                        <span>Stock</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('bilan')" id="bilan">
                        <i class="fa-solid fa-calendar-alt icon"></i>
                        <span>Bilan</span>
                    </button>
                    
                    <button class="btn-square" onclick="loadContent('invoices')" id="invoices">
                        <i class="fa-solid fa-file-invoice icon"></i>
                        <span>Factures</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('inventory')" id="inventory">
                        <i class="fa-solid fa-clipboard-list icon"></i>
                        <span>Inventaire</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('invoice-search')" id="invoice-edit">
                        <i class="fa-solid fa-edit icon"></i>
                        <span>Modifier Facture</span>
                    </button>
                </div>
                <!-- Group 2 (right) -->
                <div class="button-group">
                    <button class="btn-square" onclick="loadContent('exit')" id="sortie">
                        <i class="fa-solid fa-cube icon"></i>
                        <span>Sortie</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('journal')" id="journal">
                        <i class="fa-solid fa-book icon"></i>
                        <span>Journal</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('client')" id="client">
                        <i class="fa-solid fa-user icon"></i>
                        <span>Client</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('credit-payment')" id="cat">
                        <i class="fa-solid fa-credit-card icon"></i>
                        <span>Règlement Crédits</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('debtors')" id="credits">
                        <i class="fa-solid fa-users icon"></i>
                        <span>Débiteurs</span>
                    </button>
                    
                    
                </div>
            </div>
        </div>

        <!-- Main Content scrollable -->
        <div class="main-content" id="main-content">
            <!-- Zone pour les messages de succès/erreur -->
            <div id="message-container" style="margin-bottom: 20px;"></div>
        </div>
    </div>

    <!-- Charger jQuery et DataTables pour le dashboard -->
    <script src="{{ asset('vendor/jquery/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/buttons.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('vendor/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/buttons.html5.min.js') }}"></script>
    
    <!-- Bibliothèques pour l'export PDF -->
    <script src="{{ asset('vendor/jspdf/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('vendor/jspdf/jspdf.plugin.autotable.min.js') }}"></script>
    
    <!-- Bibliothèque pour l'export Excel -->
    <script src="{{ asset('vendor/xlsx/xlsx.full.min.js') }}"></script>
    
    <!-- PWA Script -->
    <script src="{{ asset('js/pwa.js') }}"></script>
    
    <!-- Fichier JS commun pour toutes les fonctions -->
    <script src="{{ asset('js/dashboard-common.js') }}"></script>
    
    <!-- Bootstrap JS pour les dropdowns -->
    <script src="{{ asset('vendor/popperjs/popper.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

    <script>
        // Le JavaScript est maintenant dans dashboard-common.js
        // Attendre que le script dashboard-common.js soit chargé
        function initDashboard() {
            if (typeof window.loadContent === 'function') {
                // Charger le contenu de la liste des produits par défaut
                loadContent('stock');
                
                // Vérifier s'il y a un onglet actif à charger (après redirection)
                const urlParams = new URLSearchParams(window.location.search);
                const activeTab = urlParams.get('tab') || '{{ session("active_tab") }}';
                if (activeTab) {
                    loadContent(activeTab);
                }
                
                // Afficher les messages de session si disponible
                if (typeof showSessionMessages === 'function') {
                    showSessionMessages();
                }
            } else {
                // Réessayer après un court délai si loadContent n'est pas encore disponible
                setTimeout(initDashboard, 100);
            }
        }
        
        // Initialiser soit immédiatement si le DOM est déjà chargé, soit après DOMContentLoaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDashboard);
        } else {
            // Le DOM est déjà chargé, initialiser immédiatement
            initDashboard();
        }
    </script>

</body>
</html>