
<!DOCTYPE html>
<html>
<head>
    <style>
    #client{
        background-color: white;
    }
    .container {
        background-color: #f9f9f9;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-control {
        border-radius: 4px;
        border: 1px solid #ced4da;
        box-shadow: none;
    }
    .form-group label {
        font-weight: bold;
        color: #333;
    }
    .btn-primary {
        background-color: #007bff;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        font-size: 16px;
    }
    .btn-primary:hover {
        background-color: #0056b3;
    }
    .btn-primary:focus {
        box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5);
    }
    .container1{
        background-color: #f9f9f9;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 40px;
    }
</style>
</head>
<div class="container1">
    <h1 class="text-center mb-4">Sortie de Produit</h1>

    <form action="{{ route('products.decrement') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom du produit :</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantité :</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="form-group">
            <label for="client">Client :</label>
            <input type="text" class="form-control" id="client" name="client" required style="color:rgb(0, 0, 0) !important; background-color:rgb(255, 255, 255) !important;">
        </div>
        <div class="form-group">
            <label for="phone">Numéro de Téléphone :</label>
            <input type="text" class="form-control" id="phone" name="phone">
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enregistrer la Sortie</button>
        </div>
    </form>

</html>
