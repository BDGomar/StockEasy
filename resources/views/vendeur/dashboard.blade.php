

<x-app-layout class="haut">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        @tailwind base;
        @tailwind components;
        @tailwind utilities;

        /* Assurez-vous que le body et html prennent toute la hauteur */
        body {
            height: 100%;
            margin: 0;
            background: rgb(233, 113, 113) !important;
	    overflow-y: auto;
        }

        /* Assurez-vous que le conteneur prend toute la hauteur */
        .container-fluid {
            height: 100vh; /* Hauteur de la fenêtre d'affichage */
            display: flex;
            flex-direction: column;
            border: #171515;
            background: rgb(241, 151, 151) !important;
            
        }

        /* Assurez-vous que la ligne prend toute la hauteur du conteneur */
        .row {
            flex: 1; /* Remplit l'espace restant dans le conteneur */
            display: flex;
            background-color: #535456 !important;
        }

        /* La barre latérale prend toute la hauteur disponible */
        .sidebar {
            width: 200px; /* Largeur de la barre latérale */
            flex-direction: column;
            height: 100%;
            background-color: white !important;
            padding: 1rem;
        }

        /* Conteneur des boutons */
        .button-container {
            display: flex;
            flex-direction: row; /* Disposition en ligne pour les groupes de boutons */
            height: 100%;
            gap: 1rem; /* Espacement entre les groupes */

        }
        #gauche{
            background: rgba(55, 55, 55);
        }

        /* Chaque groupe de boutons est affiché en colonne */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1; /* Chaque groupe prend une largeur égale */
        }

        /* Style pour les boutons carrés */
        .btn-square {

            align-items: center;
            justify-content: center;
            width: 100px; /* Largeur du bouton */
            height: 100px; /* Hauteur du bouton */
            background-color: #f1f3f5; /* Couleur de fond du bouton */
            color: #fffefe; /* Couleur du texte */
            border: none;
            border-radius: 8px; /* Bordure arrondie si désiré */
            font-size: 1rem; /* Taille du texte */
            font-weight: bold;
            text-align: center;
            padding: 0;
            transition: background-color 0.5s, transform 0.9s; /* Transition pour l'effet au survol */
        }

        /* Style pour les icônes */
        .icon {
            width: 4rem; /* Largeur de l'icône */
            height: 50px; /* Hauteur de l'icône */
            margin-top: 0px;

             /* Espacement entre l'icône et le texte */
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
            padding: 1rem;
            background-color: rgb(199, 198, 198); /* Couleur de fond pour le contenu principal */
            border-left: 1px solid #dee2e6; /* Bordure gauche pour séparation */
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
            background: darkorchid;
        }
        #h3{
            color: white;
            font-weight: bold;
        }
        #main-content{
            background-color: #50bbec !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-light border-right sidebar" id="gauche">
                <h3 id="h3">Tableau de bord</h3>
                <img src="{{ asset('images/easy.jpg') }}" alt="Logo" id="photo"><br><br>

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

                        <button class="btn-square" onclick="loadContent('category')" id="cat">
                            <i class="fa-solid fa-tags icon"></i>
                            <span>Catégorie</span>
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

                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content" id="main-content">

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // Charger le contenu de la liste des produits par défaut
        loadContent('stock');  // Assurez-vous que 'stock' correspond à la route '/products'
    });

    function loadContent(section) {
    if (section === 'category') {
        fetch('/categories')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section.startsWith('category/')) {
        const category = section.split('/')[1];
        fetch(`/categories/${category}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'journal') {
            fetch('/history')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('main-content').innerHTML = html;
                });
        }else if (section === 'entry') {
        fetch('/products/create')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'exit') {
        fetch('/exit-product')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'stock') {
        fetch('/products')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'statistics') {
        fetch('/statistics')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    }else if (section === 'client') {
        fetch('/clients')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            });
    } else if (section === 'fournisseur') {
        fetch('/invoices')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-content').innerHTML = html;
            })
            .catch(error => console.error('Error fetching data:', error));
    }else if (section === 'bilan') {
    fetch('/bilans')
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
        });
        }
    }
    </script>



</body>9
</html>

