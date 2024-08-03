<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            text-align: center;
            font-size: 2em;
            color: #333;
        }

        .omar {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .col-md-6 {
            flex: 1 1 calc(50% - 30px);
            box-sizing: border-box;
            margin-bottom: 15px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .card-title {
            font-size: 1.5em;
            margin-bottom: 15px;
            color: #007bff;
        }

        .btn-primary {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-return {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #6c757d;
            color: white;
            font-size: 16px;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn-return:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Catégories</h1>
        <div class="omar">
            @foreach($categories as $category)
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $category->category }}</h5>
                            <button class="btn-primary" onclick="window.location.href='{{ route('categories.products', $category->category) }}'">Voir les produits</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
