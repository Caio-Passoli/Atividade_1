<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Tabuada </title>
    </head>
    <body>
        <?php
            $a = 1;
            $b = 0;
            while ($a <= 20){
                while ($b <= 10){
                    $resultado = $a*$b;
                    echo $a.' x '.$b.' = '.$resultado.'<br>';
                    $b ++;
                }
                echo '<br><br>';
                $a++;
                $b = 0;
            }
        ?>
    
    </body>
</html>