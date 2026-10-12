<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #26364a;">
    <div class="container">

        <!-- Website name -->
        <a class="navbar-brand fw-bold" href="{{ route('students.index') }}">
            Training Institute
        </a>

        <!-- Mobile menu button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                        href="{{ route('students.index') }}"
                    >
                        Students
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                        href="{{ route('courses.index') }}"
                    >
                        Courses
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>
