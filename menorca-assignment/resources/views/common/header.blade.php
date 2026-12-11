<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold" href="{{ route('user.list') }}">
            MyBlog
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.list') ? 'active' : '' }}"
                    href="{{ route('user.list') }}">
                        Users
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blogs.list') ? 'active' : '' }}"
                    href="{{ route('blogs.list') }}">
                        Blogs
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blogs.create') ? 'active' : '' }}"
                    href="{{ route('blogs.create') }}">
                        New blog
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
