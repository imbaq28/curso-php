<?php
    $name = "Miguel";    
    $isDev = true;
    $age =3;     

    $isOld = $age > 40;

    /*if($isOld) {
        echo "<h2>EREs viejo, lo siento</h2>";
    } else if($isDev){
        echo "<h2>No eres viejo, pero eres dev. Estad jodido </h2>";
    } else{
        echo "<h2>EREs joven, felicidades</h2>";
    }*/

    define('LOGO_URL', 'https://www.logotypes101.com/logos/203/272663FA02DE2DAA2BBAE2FC39F14783/php.png');
    
    $output = "Hola $name, con una edad de $age. -_-";

    $outputAge = match($age){
        0, 1, 2 => "Eres un bebe, $name",
        3, 4, 5, 6, 7, 8, 9, 10 => "Eres un niño, $name",
        
        
        default => "Eres un adulto, $name",
    };

    $bestLanguages = ["PHP", "JavaScript", "Python",1, 2];
    $bestLanguages [] = "Java";
    $bestLanguages[] = "TypeScript";
    /*$outputAge = $isOld
        ? 'Eres viejo, lo siento'
        : 'Eres joven, felicidades';
*/
    $person = [
        "name" => "Miguel",
        "age" =>78,
        "isDev" => true,
        "languages" => ["PHP","JavaScript","Phyton"],
    ];
?>

<!--<h3>El mejor lenguaje es 
    <?= $bestLanguages[3]?>
</h3>
-->

<ul>
    <?php foreach ($bestLanguages as $key => $language) : ?>
        <li><?= $key . " " . $language ?></li>
        <?php endforeach; ?>
</ul>



<h2><?= $outputAge?></h2>
<!--
<?php  if($isOld) : ?>
        <h2>EREs viejo, lo siento</h2>
<?php elseif($isDev) : ?>
         <h2>No eres viejo, pero eres dev. Estad jodido </h2>
<?php else : ?>
        <h2>EREs joven, felicidades</h2>
<?php endif; ?>
-->

<img src="<?= LOGO_URL ?>" alt="PHP Logo" width="200">

<h1>
    <?= $output ?>
</h1>

<style>
    :root {
        color-scheme: light dark;
    }

    body{
        display: grid;
        place-content: center;
    }
</style>

