<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand fw-bold" href="{{ route('users.index') }}">
            MyBlog
        </a>

        {{-- Mobile Toggle --}}
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
            aria-controls="navbarContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navigation Links --}}
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">

                {{-- Users --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('users*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('users.index') }}"
                    >
                        Users
                    </a>
                </li>

                {{-- Blogs --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ (request()->is('blogs') || request()->is('blogs/*')) && !request()->is('blogs/create') && !request()->is('blogs/*/edit') ? 'active fw-semibold' : '' }}"
                        href="{{ route('blogs.index') }}"
                    >
                        Blogs
                    </a>
                </li>

                {{-- New Blog --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('blogs/create') ? 'active fw-semibold' : '' }}"
                        href="{{ route('blogs.create') }}"
                    >
                        New blog
                    </a>
                </li>

                {{-- Trash --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('trash*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('trash.index') }}"
                    >
                        Trash
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>
