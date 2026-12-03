<?php

include '../layout.php';

ob_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    modificaProdotto($_GET['id']);
}


$updateProduct = getProductsById($_GET['id']);

?>
<div class="container">
<h1 class="text-center"> Modifica il prodotto </h1>


<form method="POST"> 
    <?php 

        [
            'id' => $id,
            'nome' => $nome, 
            'descrizione' => $descrizione,
            'categoria' => $categoria,
            'prezzo' => $prezzo,
            'disponibile' => $disponibile,
            'nome_img' => $img
        ] = $updateProduct;


    ?>
    <input class="form-control" type="text" name="nome" placeholder="Scrivi il nome del prodotto..." value = "<?=$nome?>">
    <input class="form-control mt-2" type="number" name="prezzo" placeholder="Prezzo" value = "<?=$prezzo?>">
    <select class="form-control mt-2" name="categoria">
        <option value="software" <?= $categoria === 'software' ? 'selected' : ''?>>Software</option>
        <option value="hardware" <?= $categoria === 'hardware' ? 'selected' : ''?>>Hardware</option>
    </select>
    <select class="form-control mt-2" name="disponibile">
        <option value="1" <?= $disponibile ? 'selected' : ''?>>Si</option>
        <option value="0" <?= $disponibile ? 'selected' : ''?>>No</option>
    </select>

    <input class="form-control mt-2" type="text" name="img" placeholder="Link immagine" value = "<?=$img?>">

    <textarea class="form-control mt-2" name="descrizione" placeholder="Scrivi la descrizione del prodotto"><?=$descrizione?></textarea>

    <button class="btn btn-primary mt-2">Modifica</button>
</form>
</div>


<?php
function modificaProdotto($id)
{
    


    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();
    $campiAspettati = ['nome', 'prezzo', 'categoria', 'disponibile', 'img', 'descrizione'];

    $esito = verificaCampi($campiAspettati); 

   
    if (!$esito['success']) {
        return;
    }

    [$nome, $prezzo, $categoria, $disponibile, $img, $descrizione] = $esito['campi'];

    


    try {

        //query inserimento TODO
        $query = "UPDATE prodotti
        SET nome = :nome,
            descrizione = :descrizione,
            categoria = :categoria,
            prezzo = :prezzo,
            disponibile = :disponibile,
            nome_img = :img
        WHERE id = :id"; 

        $sql = $db->prepare($query);

        $sql->bindParam(':nome', $nome);
        $sql->bindParam(':descrizione', $descrizione);
        $sql->bindParam(':categoria', $categoria);
        $sql->bindParam(':prezzo', $prezzo);
        $sql->bindParam(':disponibile', $disponibile);
        $sql->bindParam(':img', $img);
        $sql->bindParam(':id', $id);


        $sql->execute();
    } catch (PDOException $e) {
        echo $e->getMessage();
    }

    
}





$content = ob_get_clean();
layout($content, 'Modifica Prodotto');

