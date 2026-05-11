<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <author name="Kirubel Birko">
    <title>Safety</title>
</head>
<body>
    <?php

    $host = "localhost";
    $dbname = "beveiliging_db";
    $username = "root";
    $password = "";
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "INSERT INTO gebruikers (username, password) VALUES ('username', 'password')";
        $statement = $pdo->prepare($query);

        $statement->execute();
    }
    
    catch (PDOException $e) {
        echo"Foutmelding: " . $e->getMessage();
    }

    $pdo = null;

    ?>


<form>

<article>
    <h1>Login<h1>
</article>

<section class="Username">
    <input type="text" name="username" placeholder="username" required>
</section>


<section class="Password">
    <input type="text" name="password" placeholder="password" required>
</section>


<section>
    <button type="submit" class="submit-btn">Verstuur Gegevens</button>
</section>


</form>


    
</body>
</html>