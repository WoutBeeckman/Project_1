<nav>
    <ul>
        <!--Wanneer user niet is ingelogd-->
        @guest
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Registreren</a></li>
            <li><a href="{{ route('faq.index') }}">FAQ</a></li>
        @endguest

        <!--Wanneer user is ingelogd-->
        @auth
            <li><a href="{{ url('/profile') }}">Profiel</a></li>

            @if(auth()->user()->is_admin)
                <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                <li><a href="{{ route('faq.admin.index') }}">FAQ Beheer</a></li>
            @endif

            @if(auth()->user()->profile_photo)
                <li><a href="{{ route('profile.edit') }}">Edit Profiel</a></li>
            @endif

            <li><a href="{{ route('news.index') }}">Nieuwtjes</a></li>
            <li><a href="{{ route('faq.index') }}">FAQ</a></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>



        @endauth

        <li><a href="{{ route('contact.show') }}">Contact</a></li>

    </ul>
</nav>
