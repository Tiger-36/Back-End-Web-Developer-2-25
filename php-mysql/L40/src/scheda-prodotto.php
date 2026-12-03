<?php

include './layout.php';

ob_start();

$id = $_GET['id'] ?? null;

if(!isset($id)){
    header('Location:' . BASE_URL);
}



$prodotto = getProductsById(intval($id));




[
                'nome' => $nome,
                'prezzo' => $prezzo,
                'categoria' => $categoria,
                'disponibile' => $disponibile,
                'nome_img' => $img,
                'descrizione' => $descrizione
            ] = $prodotto;
?>


<?php if(isset($_GET['add-to-cart'])):
    CartSession::addToCart($id)?>
    <div class="alert alert-success">Prodotto <?=$nome?> aggiunto al carrello!</div>


<?php endif;?>

<h1 class="text-center"> <?=$nome?> </h1>

<div class="container">
    


            
                <div class="h-100">
                    <img src="<?= $img ?>" class="card-img-top" alt="<?= $nome ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?= $nome ?></h5>
                        <p class="card-text"><?= $descrizione ?></p>
                        <p><?= $prezzo ?> €</p>
                        <p class="card-text"><?=$disponibile ? 'Disponibile' : 'Non disponibile'?></p>
                        <a href="?id=<?=$id?>&add-to-cart=<?=$id?>" class="btn btn-success <?= $disponibile ? '' : 'pe-none btn-danger text-decoration-line-through'?> ">Aggiungi al carrello</a>
                    </div>
                </div>

        

    
</div>




<?php

$content = ob_get_clean();
layout($content, 'Dettaglio Prodotto');


