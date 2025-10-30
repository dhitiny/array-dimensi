<?php
    $buah = ["Apel","Jeruk","Mangga","Pisang","Anggur"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buah</title>
</head>
<body>

    <?php echo "Daftar Buah :<br>"; 
    for($i=0; $i<count($buah); $i++) {
    echo ($i + 1) . "." . $buah[$i] . "<br>";
    }
    ?>
    
</body>
</html>