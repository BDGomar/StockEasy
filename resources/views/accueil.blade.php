<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Entouré</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body{
        background: linear-gradient(to right, rgb(66, 194, 237), white,rgb(66, 194, 237)); /*ajoute une image de fond*/

    }

    form {
      max-width: 600px;
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
      align-items: center;
      justify-content: center;

    }

    label {
      display: block;
      font-size: 23px;
      font-weight: bold;
      font-family: 'Times New Roman', Times, serif;

    }

    input,
    textarea,
    select {
      width: 95%;
      padding: 8px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical; /* Permet la redimension verticale uniquement */
    }

    button {
      background-color: #010203;
      color: #fff;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      float: center;
      margin-bottom: 30px;
    }

    label input[type="checkbox"] {
      margin-right:30px;
    }
    .contenue2{
      width: 500px;
      margin-left: 50px;
      margin-bottom: 50px;

      border-radius: 10px;
      box-shadow: 20px 30px 25px rgba(0, 0, 0, 0.15);
    }
    .contenue{

    width: 40%;

   background: rgba(232, 217, 217, 0.5);
   padding: 28px;
   margin: 500 15px;
   border-radius: 10px;
   box-shadow: inset 2px 2px 2px white;
   margin-left: 400px;
   margin-top: 100px;
  }

  .form-titre{
    font-size: 26px;
    font-weight: bold;
    text-align: center;
    padding-bottom: 4px;
    color: rgb(16, 2, 2);
    text-shadow: 2px 2px 2px rgb(239, 238, 238);
    border-bottom: solid 1px white;
  }
    </style>
</head>
<body>
    <div class="formulaire">
        <div class="contenue">
          <div class="contenue2">
            <h2 class="form-titre">Authentification</h2>
            <form action="traitement_du_formulaire.php" method="post" class="don-formulaire">
              <div class="donateur-info">
                  <label for="nom">login</label>
                  <input type="text" id="nom" name="nom" required><br><br><br>
                  <label for="email">Password</label>
                  <input type="email" id="email" name="email" required>

              </div>

              <button type="submit">Valider</button>
          </form>

        </div>
      </div>

    <!-- Scripts JS nécessaires pour Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
