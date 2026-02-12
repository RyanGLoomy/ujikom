<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Admin Toko Elektronik') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap">
    <style>
        :root {
            --sidebar-bg: #2f5eb8;
            --sidebar-dark: #244a8f;
            --page-bg: #f6f8fc;
            --card-border: #e4e9f1;
            --text-muted: #6b7280;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: var(--page-bg);
        }

        .admin-shell {
            min-height: 100vh;
            display: flex;
        }

        .admin-sidebar {
            width: 240px;
            background: linear-gradient(180deg, var(--sidebar-bg), var(--sidebar-dark));
            color: #fff;
            padding: 20px 16px;
        }

        .admin-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 24px;
        }

        .admin-nav .nav-link {
            color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 6px;
        }

        .admin-nav .nav-link.active,
        .admin-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .admin-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid var(--card-border);
            padding: 12px 24px;
        }

        .admin-content .container {
            max-width: 1200px;
        }

        .admin-card {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
            height: 100%;
        }

        .card-label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .table-wrapper {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 12px;
        }

        .table thead th {
            background: #f2f5fb;
            border-bottom: 1px solid var(--card-border);
            color: #475569;
            font-weight: 600;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .btn-soft {
            background: #e9efff;
            color: #2852a6;
            border: 1px solid #d7e0f9;
        }

        .btn-soft:hover {
            background: #d8e3ff;
            color: #1f3f86;
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">Admin Toko Elektronik</div>
        <nav class="nav flex-column admin-nav">
            <a class="nav-link" href="<?= site_url('/') ?>">Dashboard</a>
            <a class="nav-link" href="<?= site_url('/produk') ?>">Produk</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar d-flex justify-content-between align-items-center">
            <div class="text-muted">Panel Admin</div>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark">admin</span>
            </div>
        </div>

        <div class="container py-4">
            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>
</body>
</html>