<?php

include './layout.php';





if(count(CartSession::getCart()) > 0 ){
    insertOrder();
}




ob_start();
?>
<div class="container">
<h1 class="text-center"> Pagamento </h1>
</div>


<?php

$content = ob_get_clean();
layout($content, 'Pagamento');