<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
    <?php
    
        echo "<nav class=navbar navbar-light bg-light>";
        echo "<form class=form-inline>";
        echo "<div class=row>";
        echo "<div class=col-sm-9>";
            echo"<input class=form-control mr-sm-2 type=search placeholder=Artiste aria-label=Search>";
        echo"</div>";
        echo "<div class=col-sm-3>";
            echo"<button class=btn btn-outline-success my-2 my-sm-0 type=submit>Go!</button>";
        echo"</div>";
        echo"</div>";
        echo "</form>";
        echo "</nav>";
    
    ?>
</body>
</html>