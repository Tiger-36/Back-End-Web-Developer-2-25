<?php

include '../layout.php';

$auth->requireLogin();

ob_start();

$prodotti = getProducts();
?>
<a class="btn btn-info" href="./crea-prodotto.php">Crea Prodotto</a>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>DESCRIZIONE</th>
            <th>CATEGORIA</th>
            <th>PREZZO</th>
            <th>DISPONIBILE</th>
            <th>IMMAGINE</th>
            <th>AZIONI</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($prodotti as $p):
            [
            'id'=>$id,
            'nome'=>$nome, 
            'prezzo'=>$prezzo, 
            'categoria'=>$categoria, 
            'disponibile'=>$disponibile, 
            'nome_img'=>$img, 
            'descrizione'=>$descrizione
            ] = $p;
        ?>
        <tr>
            <td><?=$id?></td>
            <td><?=$nome?></td>
            <td><?=$descrizione?></td>
            <td><?=$categoria?></td>
            <td><?=$prezzo?></td>
            <td><?=$disponibile ? 'Si' : 'No'?></td>
            <td><img src="<?=$img?>" width="100"/></td>
            <td>
                <a href="./modifica-prodotto.php?id=<?=$id?>" class="btn btn-warning">Modifica</a>
                <a href="?id=<?=$id?>" class="btn btn-danger" target="_blank">Elimina</a>
            </td>
        </tr>

        <?php endforeach; ?>
    </tbody>
</table>

<?php

if(isset($_GET['id'])){
    deleteProductById($_GET['id']);
    ?>

    <script>
        window.close()
    </script>

    <?php
}


$content = ob_get_clean();
layout($content, 'Dashboard');