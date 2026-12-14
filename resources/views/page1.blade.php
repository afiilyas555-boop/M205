<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>bonjour : {{ $nom }} - {{ $prenom }}</p>
    <p>age : {{ $age }}</p>

    <ul>
        <?php
            foreach($skills as $skill){
                echo "<li>$skill</li>";
            }
            ?>
    </ul>

    <p>les information de le filiere : {{ $filiers->nom }}, {{ $filiers->prenom }},{{ $filiers->age }}</p>
    <ol>    
        
    </ol>


</body>
</html>