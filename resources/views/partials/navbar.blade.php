<nav class="navbar">

    <div class="navbar-top">
{{--        hamburger knop--}}
        <button id="menuToggle" class="menu-toggle" aria-label="Open menu">
            <span id="menuIcon">☰</span>
        </button>

{{--        profile icon--}}
        <a href="{{ route('dashboard') }}" class="profile-icon">
            <img src="{{ asset('images/profile.png') }}" alt="Profile">
        </a>

    </div>

{{--    uitklapbare menu--}}
    <div id="navMenu" class="nav-menu">

        <a href="{{ route('home') }}">Homepage</a>
        <a href="{{ route('dashboard') }}">Profile</a>
        <a href="{{ route('shop') }}">Store</a>
    </div>


</nav>
