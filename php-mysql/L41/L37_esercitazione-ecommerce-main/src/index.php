<?php

include './layout.php';

ob_start();
$prodotti = getProducts();
?>

<h1 class="text-center"> I nostri prodotti </h1>

<div class="container">
    <div class="row g-4">

        <?php foreach ($prodotti as $p):

            [
                'id' => $id,    
                'nome' => $nome,
                'prezzo' => $prezzo,
                'categoria' => $categoria,
                'disponibile' => $disponibile,
                'nome_img' => $img,
                'descrizione' => $descrizione
            ] = $p;

        ?>

            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <img src="<?= $img ?>" class="card-img-top" alt="<?= $nome ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?= $nome ?></h5>
                        <p class="card-text"><?= $descrizione ?></p>
                        <p><?= $prezzo ?> €</p>
                        <p class="card-text"><?=$disponibile ? 'Disponibile' : 'Non disponibile'?></p>
                        <a href="./scheda-prodotto.php?id=<?=$id?>" class="btn btn-success <?= $disponibile ? '' : 'pe-none btn-danger text-decoration-line-through'?> ">Acquista</a>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>
<?php

$content = ob_get_clean();
layout($content, 'Home');


