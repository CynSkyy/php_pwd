<?php

echo "Hello World <br>";
echo "contoh 1<br>";

// simbol line

// single line commant

/* multiple line comment*/

// php dapat membuat html 

echo "<strong>ini contoh bold </strong>";
echo "<p>contoh paragraf</p>";

$nama = "rasyid"; // String
$angka = 12; // int
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <?php echo "ini php di dalam html";?>

      <form>
        <input type="text" value = "<?=$nama?>">
      </form>
</body>
</html>

<?php 
    echo "sintaks di luar html";
    echo "<br>"  ;
    $status = true;

    if($status == true){
        echo "ini sudah aktif";

    }else{
        echo "ini belum aktif";
    }

    echo "<br>";

    $string1 = 'ini kalimat pertama';
    $string2 = 'ini kalimat kedua'.$string1 ;
    echo $string2;
    echo"<br>";

    $no = '1';
    echo (int)$no; // casting ke int

    for($i = 0;$i<10;$i++){
        echo "angka ke - $i";
        echo "<br>";
    }

    define('phi',3.14); // constanta
    echo "<br>".phi;

    $x = 10;
    $y = 20;

    $hasil = ($x > $y) ? "benar" : "salah"; //sintaks tennary
    echo "<br>";
    echo "apakah $x > $y : $hasil"; 

    echo "coba pakai while";
    echo "<br>";
    $i = 0;
    while($i <= 10){
        echo "perulangan ke- $i";
        echo "<br>";
        $i++;
    }
    

    $array = array(); // array type casting
    $array2 = []; // array
?>
