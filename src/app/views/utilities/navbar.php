<style>
    .user-icon {
        position: relative;
        top: 1px;
    }
</style>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/auth/dashboard">
            Auth
        </a>
        <but class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </but>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="dropdown ms-auto">
                <a class="btn dropdown-toggle align-items-center gap-2"
                    href="#" role="button" data-bs-toggle="dropdown">

                    <i class="fa-solid fa-user user-icon"></i>
                    <?= $_SESSION['user']['userEmail']; ?>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="/auth/logout">
                            <i class="fa-solid fa-right-from-bracket me-1"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>