<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Entouré</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<!-- Stylisation -->
    <style>
        body{
    font-family: Arial,  sans-serif;
    background: linear-gradient(to right, rgb(66, 194, 237), white,rgb(66, 194, 237)); /*ajoute une image de fond*/;
    margin: 0;
    justify-content: center;
    padding: 0;display: flex;
    align-items: center;
    height: 100vh;
}
.chu{
    background-color: aliceblue;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 10px rgba(0,0,0, 1);
    width: 400px;
}
form{
    display: flex;
    flex-direction: column;
}
label{
    margin-bottom: 5px;
    font-weight: bold;
}
input{
    margin-bottom: 15px;
    padding: 10px;border: 2px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
}
button{
    padding: 10px;background-color: coral;
    color:beige;border: none;border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
}
button:hover{
    background-color: #0056b3;
}

    </style>
</head>

<body>
    <div class="chu">
        <form id="myform">

          <label for="nom">LOGIN</label>
          <input type="text" name="nom" id="nom" required><br>
          <label for="pass">Password:</label>
          <input type="text" name="pass" id="pass" required><br>
          <label for="mail">Email:</label>
          <input type="email" name="mail"id="mail">
          <button type="submit" >valider</button>
       </form>

    </div>
</body>
