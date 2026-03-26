<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Sistem Inventaris Gudang</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="assets/css/custom.css" rel="stylesheet">
    
    <style>
      
        .navbar-brand {
            font-weight: bold;
            color: #5bbfc4;
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #e8f8f6;
            border-right: 1px solid #d7f1ee;
        }

        .nav-link {
            color: #3b6f73;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #6fcfc3;
            color: #ffffff;
        }

        .nav-link i {
            margin-right: 8px;
            color: #5bbfc4;
        }

        .nav-link:hover i,
        .nav-link.active i {
            color: #ffffff;
        }

        .card {
            box-shadow: 0 4px 12px rgba(91, 191, 196, 0.25);
            border: none;
            margin-bottom: 20px;
        }

        /* Badge stok */
        .badge-stok {
            font-size: 0.8em;
            padding: 5px 10px;
            background-color: #f2a7b8;
            color: #ffffff;
        }

    </style>
</head>
<body>
    <!-- Navbar akan diinclude di setiap halaman -->