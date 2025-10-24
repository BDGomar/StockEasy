<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Gestionnaire</title>
    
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
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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
            background-color: rgb(251, 251, 251) !important;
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
            height: calc(100vh - 70px); /* Hauteur de la fenêtre d'affichage moins la navbar */
            display: flex;
            flex-direction: row;
            background: rgba(55, 55, 55);
            margin-top: 0;
            overflow: hidden; /* Empêche le scroll sur le conteneur principal */
        }

        /* La barre latérale prend toute la hauteur disponible */
        .sidebar {
            width: 200px; /* Largeur de la barre latérale */
            flex-direction: column;
            height: 100%; /* Hauteur complète du conteneur parent */
            background-color: rgb(178, 226, 202) !important;
            padding: 1rem;
            border-top: 5px solid #7ec8e8;
            border-right: 1px solid #dee2e6; /* Bordure droite pour séparation */
            position: relative; /* Position relative au conteneur parent */
            z-index: 999; /* Au-dessus du contenu */
            overflow-y: auto; /* Scroll vertical si nécessaire */
            flex-shrink: 0; /* Empêche la réduction de la sidebar */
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
            height: 100%; /* Hauteur complète du conteneur parent */
            overflow-y: auto; /* Scroll vertical pour le contenu principal */
            overflow-x: hidden; /* Pas de scroll horizontal */
            position: relative; /* Position relative pour le contenu */
        }
        #photo{
            width: 100%;
            height: 80px; /* Réduit la hauteur */
            object-fit: cover;
            margin-bottom: 20px; /* Réduit la marge */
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

/* Amélioration pour les écrans plus petits */
@media (max-width: 1200px) {
    .sidebar {
        width: 180px; /* Réduire légèrement la sidebar */
    }
    
    .main-content {
        margin-left: 180px;
        width: calc(100% - 180px);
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

/* Styles minimaux pour le dashboard - pas de forçage */
#main-content .table-container {
    margin: 20px 0;
}

#main-content .dataTables_wrapper {
    margin: 20px 0;
}
    </style>
</head>
<body>
    <!-- Navigation avec utilisateur connecté -->
    <nav class="navbar navbar-expand-md navbar-light navbar-dashboard">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">EasyStock - Gestionnaire</a>
            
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
            <img src="{{ asset('images/easy.jpg') }}" alt="Logo" id="photo"><br><br>

            <div class="button-container" id="menu">
                <!-- Group 1 (left) -->
                <div class="button-group">
                    <button class="btn-square" onclick="loadContent('entry')" id="entré">
                        <i class="fa-solid fa-cart-shopping icon"></i>
                        <span>Entrée</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('stock')" id="stock">
                        <i class="fa-solid fa-box icon"></i>
                        <span>Stock</span>
                    </button>
                </div>
                <!-- Group 2 (right) -->
                <div class="button-group">
                    <button class="btn-square" onclick="loadContent('journal')" id="journal">
                        <i class="fa-solid fa-book icon"></i>
                        <span>Journal</span>
                    </button>
                    <button class="btn-square" onclick="loadContent('category')" id="cat">
                        <i class="fa-solid fa-tags icon"></i>
                        <span>Catégorie</span>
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
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    
    <!-- Bibliothèques pour l'export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    
    <!-- Bibliothèque pour l'export Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    
    <!-- Fichier JS commun pour toutes les fonctions -->
    <script src="{{ asset('js/dashboard-common.js') }}"></script>
    
    <!-- Bootstrap JS pour les dropdowns -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- PWA Script -->
    <script src="{{ asset('js/pwa.js') }}"></script>

    <script>
        // Le JavaScript est maintenant dans dashboard-common.js
        document.addEventListener('DOMContentLoaded', function() {
            // Charger le contenu de la liste des produits par défaut
            loadContent('stock');
            
            // Vérifier s'il y a un onglet actif à charger (après redirection)
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab') || '{{ session("active_tab") }}';
            if (activeTab) {
                loadContent(activeTab);
            }
            
            // Afficher les messages de session
            showSessionMessages();
        });
    </script>

</body>
</html>