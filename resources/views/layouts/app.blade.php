
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute')</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        /* General page styling */
        body {
            background-color: #f4f6f9;
            color: #212529;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Main content */
        main.container {
            width: 100%;
            max-width: 1200px;
            flex: 1;
            margin: 0 auto;
            padding-top: 32px;
            padding-bottom: 48px;
        }

        /* Headings */
        h1 {
            color: #26364a;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        h2, h3, h4, h5 {
            color: #26364a;
        }

        /* Cards and forms */
        .card {
            border: 1px solid #e1e5eb;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        }

        .card-header {
            background-color: #26364a;
            color: white;
            font-weight: 600;
        }

        .form-label {
            color: #26364a;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6686b5;
            box-shadow: 0 0 0 0.2rem rgba(38, 54, 74, 0.12);
        }

        /* Buttons */
        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }

        .btn-primary {
            background-color: #26364a;
            border-color: #26364a;
        }

        .btn-primary:hover {
            background-color: #1b2736;
            border-color: #1b2736;
        }

        /* Tables */
        .table-responsive {
            background-color: white;
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #26364a;
            color: white;
            font-weight: 600;
            white-space: nowrap;
            padding: 14px 12px;
        }

        .table td {
            padding: 12px;
        }

        .table tbody tr:hover td {
            background-color: #f3f6fa;
        }

        /* CRUD action buttons */
        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .actions form {
            margin: 0;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .page-link {
            color: #26364a;
        }

        .page-item.active .page-link {
            background-color: #26364a;
            border-color: #26364a;
        }

        /* Links */
        a:not(.btn) {
            text-decoration: none;
        }

        a:not(.btn):hover {
            text-decoration: underline;
        }

        /* Small-screen spacing */
        @media (max-width: 576px) {
            main.container {
                padding-top: 20px;
                padding-bottom: 28px;
            }

            h1 {
                font-size: 1.6rem;
            }

            .table td,
            .table th {
                padding: 9px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    @include('partials.navbar')

    <!-- Main Page Content -->
    <main class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Page-specific JavaScript -->
    @stack('scripts')

</body>
</html>
