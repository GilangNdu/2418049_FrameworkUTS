<!DOCTYPE html>
<html lang="en">
@include('DashboardAdmin.master.header')

<body class="sb-nav-fixed">
    @include('DashboardAdmin.master.Top')

    <div id="layoutSidenav">
        @include('DashboardAdmin.master.side')

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &amp;copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &amp;middot;
                            <a href="#">Terms &amp;amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('page-script')
</body>

</html>
