<?php
$folder = $auth->getUserRole() === 'admin' ? 'admin' : 'customer';
?>


<header class="position-sticky top-0 z-3 bg-white">
    <nav class="nav nav-pills d-flex justify-content-center p-2">
        <ul class="nav justify-content-center  mb-2">
            <li class="nav-item">
                <a href=<?= BASE_URL ?> class="nav-link px-2 text-body-primary">Home</a>
            </li>
            <?php if ($auth->isLoggedIn()): ?>
                <li class="nav-item">
                    <a href="<?= BASE_URL . "$folder/dashboard.php" ?>" class="nav-link px-2 text-body-primary">Dashboard</a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a href="<?= BASE_URL . 'carrello.php' ?>" class="nav-link px-2 text-body-primary">Carrello</a>
            </li>

            <?php if (!$auth->isLoggedIn()): ?>
            </ul>
            <ul class="nav justify-content-end  mb-2 ms-4">
                <li class="nav-item">
                    <a href="<?= BASE_URL . 'login.php' ?>" class="nav-link px-2 text-dark bg-warning ms-2">Accedi</a>
                </li>
                <li class="nav-item">
                    <a href="<?= BASE_URL . 'register.php' ?>" class="nav-link px-2 text-dark bg-warning ms-2">Registrati</a>
                </li>
            </ul>
        <?php endif; ?>

        <?php if ($auth->isLoggedIn()): ?>
            <ul class="nav justify-content-end  mb-2 ms-4">
            <li class="nav-item">
                <a href="<?= BASE_URL ?>logout.php" class="nav-link px-2 text-dark bg-warning ms-2">Logout</a>
            </li>
            </ul>
        <?php endif; ?>
    </nav>
</header>