<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
          content="width=device-width, initial-scale=1.0">
    <title>Pozdrav</title>
</head>
<body>
      <?php
      $hour = date('H');
      if ($hour < 12)
      {
        echo "<h3>Dobré ráno</h3>";
      }
      elseif ($hour < 18)
      {
        echo "<h3>Dobrý deň</h3>";
      }
      else
      {
        echo "<h3>Dobrý večer</h3>";
      }
      ?>
</body>
</html>