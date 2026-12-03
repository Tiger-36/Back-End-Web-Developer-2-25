<?php

include './layout.php';

ob_start();

$carrello = $_SESSION['cart'];

$prodotti = [];

if(count($carrello) > 0 ){
    $ids = array_keys($carrello);
    $prodotti = getProductList(...$ids);
}

?>

<h1 class="text-center"> Carrello </h1>

<?php if(count($carrello) === 0 ):?>

    <p class="alert alert-info">Il carrello è vuoto</p>
<?php endif?>


<table class="table">
    <thead>
        <tr>
            
            <th>NOME</th>
            <th>PREZZO</th>
            <th>QUANTITA</th>
            <th>AZIONI</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($prodotti as $p):
            [
            'id' => $id,
            'nome'=>$nome, 
            'prezzo'=>$prezzo, 
            ] = $p;
        ?>
        <tr>
            
            <td><?=$nome?></td>
            <td><?=$prezzo?></td>
            <td><?=$carrello[$id]?></td>
            
            <td>
                <a href="./modifica-prodotto.php?id=<?=$id?>" class="btn btn-warning">Modifica</a>
                <a href="?id=<?=$id?>" class="btn btn-danger" target="_blank">Elimina</a>
            </td>
        </tr>

        <?php endforeach; ?>
    </tbody>
</table>













<?php

$content = ob_get_clean();
layout($content, 'Carrello');