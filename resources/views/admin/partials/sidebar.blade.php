<!-- Sidebar -->
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" style="width: 250px; height: 100vh; position: fixed; overflow-y: auto; transition: width 0.3s ease;">

    <!-- Flèche de toggle (nouvel élément) -->
    <div class="sidebar-toggle-header d-flex justify-content-end pe-3 pt-2">
        <button class="btn btn-link text-white p-0" id="sidebarToggleBtn">
            <i class="fas fa-chevron-left toggle-icon"></i>
        </button>
    </div>

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center p-3" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-home"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Admin Immobilier</div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link p-3" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Tableau de Bord</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading p-3">
        Gestion
    </div>

    <!-- Agents -->
    <li class="nav-item">
        <a class="nav-link p-3" href="{{ route('admin.agents.index') }}">
            <i class="fas fa-fw fa-user-tie"></i>
            <span>promoteur</span>
        </a>
    </li>

    <!-- Propriétés -->
    <li class="nav-item">
        <a class="nav-link p-3" href="{{ route('admin.properties.index') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Propriétés</span>
        </a>
    </li>

    <!-- Actualités -->
    <li class="nav-item">
        <a class="nav-link p-3" href="{{ route('admin.news.index') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Actualités</span>
        </a>
    </li>

    <!-- Messages -->
    <li class="nav-item">
        <a class="nav-link p-3" href="{{ route('admin.demandes.index')}}" >
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Demandes</span>
        </a>
    </li>

    <!-- Contacts -->
    <li class="nav-item">
        <a class="nav-link p-3" href="/admin/messages">
            <i class="fas fa-fw fa-envelope"></i>
            <span>Messages</span>
        </a>
    </li>

    <!-- À propos -->
    <li class="nav-item">
        <a class="nav-link p-3" href="{{ route('admin.about.edit') }}">
            <i class="fas fa-fw fa-info-circle"></i>
            <span>À propos</span>
        </a>
    </li>

    <!-- Deconnexion -->
    <li class="nav-item">
    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="nav-link p-3 btn btn-link" style="cursor: pointer;">
            <i class="fas fa-fw fa-info-circle"></i>
            <span>Déconnexion</span>
        </button>
    </form>
</li>

</ul>
<style>
    /* Styles pour le toggle */
    .sidebar-collapsed {
        width: 80px !important;
    }

    .sidebar-collapsed .sidebar-brand-text,
    .sidebar-collapsed .nav-link span {
        display: none !important;
    }

    .sidebar-collapsed .nav-link {
        text-align: center;
        padding: 1rem 0.5rem !important;
    }

    .sidebar-collapsed .nav-link i {
        margin-right: 0 !important;
    }

    .sidebar-collapsed .toggle-icon {
        transform: rotate(180deg);
    }

    .sidebar-collapsed ~ #page-content-wrapper {
        margin-left: 80px !important;
    }

    /* Amélioration de l'affichage des icônes */
    .nav-link i {
        width: 1.2rem;
        text-align: center;
        margin-right: 0.5rem;
    }
</style>
<script>
    $(document).ready(function() {
        $('#sidebarToggleBtn').click(function() {
            $('#accordionSidebar').toggleClass('sidebar-collapsed');

            // Animation de la flèche
            $('.toggle-icon').toggleClass('fa-chevron-left fa-chevron-right');

            // Pour les écrans petits, on peut ajouter une logique supplémentaire
            if ($(window).width() < 768) {
                $('#accordionSidebar').toggleClass('show');
            }
        });
    });
</script>
<!-- End of Sidebar -->
<!-- End of Sidebar -->
