<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">

    <link rel="icon" href="">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">

    <title><?php echo $title; ?> &#8212; hudsam Labs</title>
    <style>
        /* Classic Boomer-Friendly Vintage Style */
        body {
            background-color: #f7f1e3; /* Warm paper/cream background */
            font-family: "Georgia", "Times New Roman", Times, serif; /* Readable classic serif font */
            color: #2c1a04; /* Deep dark brown for high contrast and readability */
            font-size: 18px; /* Larger font size for better readability */
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6, .fs-4 {
            font-family: "Georgia", "Times New Roman", Times, serif;
            font-weight: bold;
            color: #5c3d12; /* Rich elegant classic brown */
            text-shadow: 1px 1px 1px #fff;
        }

        /* Double border styling to simulate a vintage look */
        .classic-border {
            border: 3px double #8c6239 !important;
            padding: 15px;
            background-color: #fffaf0; /* Ivory white for content boxes */
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.1);
        }

        /* Vintage table styling */
        table > thead, tfoot > tr > th {
            text-align: center;
            background-color: #8c6239 !important;
            color: #ffffff !important;
            font-size: 19px;
            font-weight: bold;
        }

        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #fcf8f2;
        }

        .table-hover > tbody > tr:hover {
            background-color: #f0e6d2 !important;
        }

        /* Classic high-contrast 3D buttons */
        .btn-outline-primary, .btn-primary {
            background-color: #5c3d12 !important;
            color: #ffffff !important;
            border: 2px solid #3e2507 !important;
            font-weight: bold !important;
            box-shadow: 2px 2px 0px #3e2507;
            text-shadow: none;
        }
        .btn-outline-primary:hover, .btn-primary:hover {
            background-color: #8c6239 !important;
            box-shadow: 1px 1px 0px #3e2507;
            transform: translateY(1px);
        }

        .btn-outline-danger, .btn-danger {
            background-color: #a30000 !important;
            color: #ffffff !important;
            border: 2px solid #5c0000 !important;
            font-weight: bold !important;
            box-shadow: 2px 2px 0px #5c0000;
        }
        .btn-outline-danger:hover, .btn-danger:hover {
            background-color: #cc0000 !important;
            box-shadow: 1px 1px 0px #5c0000;
            transform: translateY(1px);
        }

        .btn-outline-secondary, .btn-secondary {
            background-color: #7f8c8d !important;
            color: #ffffff !important;
            border: 2px solid #5d6d7e !important;
            font-weight: bold !important;
            box-shadow: 2px 2px 0px #5d6d7e;
        }

        /* Custom style for input controls */
        .form-control, .form-select {
            border: 2px solid #8c6239 !important;
            background-color: #fffdfa !important;
            font-size: 18px !important;
            color: #2c1a04 !important;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 5px #8c6239 !important;
            background-color: #ffffff !important;
        }

        /* Double divider line for retro feel */
        .vintage-divider {
            border: 0;
            border-top: 4px double #8c6239;
            opacity: 0.8;
            margin: 20px 0;
        }

        /* DataTables custom controls styles */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 2px solid #8c6239 !important;
            background-color: #fffdfa !important;
            padding: 4px 10px !important;
        }
    </style>
</head>
<body>

<div class="container py-3">
    <header>
        <div class="d-flex flex-column flex-md-row align-items-center pb-3 mb-4 border-bottom" style="border-bottom: 4px double #8c6239 !important;">
            <a href="/" class="d-flex align-items-center text-dark text-decoration-none">
                <span class="fs-3 fw-bold" style="color: #5c3d12; letter-spacing: 1px;">📜 BUKU ADMINISTRASI DATA WARGA 📜</span>
            </a>

            <nav class="d-inline-flex mt-2 mt-md-0 ms-md-auto">
                <a class="me-3 py-2 text-decoration-none" href="https://github.com/hudsam/crud-native" target="_blank" style="color: #5c3d12; font-weight: bold; text-decoration: underline;">
                    <i class="bi bi-github"></i> Arsip GitHub
                </a>
            </nav>
        </div>
    </header>
</div>
