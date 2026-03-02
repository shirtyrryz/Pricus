<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?> | Dealership ERP</title>

    <?= $this->Html->css('/adminlte/plugins/fontawesome-free/css/all.min.css') ?>
    <?= $this->Html->css('/adminlte/dist/css/adminlte.min.css') ?>
    
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="/" class="nav-link">Home</a>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="/" class="brand-link">
            <span class="brand-text font-weight-light">Pricus Exclusive</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="/sales-orders" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Sales Orders</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/dealers" class="nav-link">
                            <i class="nav-icon fas fa-store"></i>
                            <p>Dealers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/customers" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Customers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/employees" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Employees</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/sales-returns" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Sales Returns</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/customers" class="nav-link">
                            <i class="nav-icon fas fa-car"></i>
                            <p>Vehicle Models</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/customers" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Customers</p>
                        </a>
                    </li>`
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content pt-4">
            <div class="container-fluid">
                <?= $this->Flash->render() ?>
                
                <?= $this->fetch('content') ?>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Copyright &copy; 2026 Pricus Exclusive.</strong>
    </footer>

</div>

<?= $this->Html->script('/adminlte/plugins/jquery/jquery.min.js') ?>
<?= $this->Html->script('/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>
<?= $this->Html->script('/adminlte/dist/js/adminlte.min.js') ?>

<?= $this->fetch('script') ?>
</body>
</html>