<nav class="navbar">

    <div class="navbar-top">
{{--        hamburger knop--}}
        <button id="menuToggle" class="menu-toggle" aria-label="Open menu">
            <span id="menuIcon">☰</span>
        </button>

{{--        profile icon--}}
        <a href="#" class="profile-icon">
            <img src="{{ asset('images/profile.png') }}" alt="Profile">
        </a>

    </div>

{{--    uitklapbare menu--}}
    <div id="navMenu" class="nav-menu">

        <a href="#">Homepage</a>
        <a href="#">Profile</a>
        <a href="#">Store</a>
    </div>


</nav>
