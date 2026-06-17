<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=portada">🛒 ProdiSec ITSI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ((isset($_GET['action']) && $_GET['action'] === 'portada') || !isset($_GET['action'])) ? 'active' : '' ?>" href="index.php?action=portada">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['action']) && $_GET['action'] !== 'portada') ? 'active' : '' ?>" href="index.php?action=index">📦 Módulo CRUD</a>
                </li>
            </ul>
        </div>
    </div>
</nav>