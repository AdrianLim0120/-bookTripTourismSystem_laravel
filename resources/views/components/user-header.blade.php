<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
    .nav-link {
        text-decoration: none;
        color: #333;
    }

    .nav-link.active {
        color: #ffffff;
        font-weight: bold;
    }
</style>

<header
    style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background-color:rgb(194, 194, 194); margin:0;">
    <div class="header-left">
        <a href="{{ url('/home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="BookTrip Logo" style="height: 80px;">
        </a>
    </div>

    <div class="header-right" style="display: flex; align-items: center;">
        <nav>
            <ul style="display: flex; list-style: none; margin: 0; padding: 0;">
                <li style="margin-right: 15px;">
                    <a href="{{ url('/home') }}" class="nav-link {{ Request::is('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li style="margin-right: 15px;">
                    <a href="{{ url('/about') }}" class="nav-link {{ Request::is('about') ? 'active' : '' }}">
                        About Us
                    </a>
                </li>
                <li style="margin-right: 30px;">
                    <a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : '' }}">
                        Contact Us
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Human Icon -->
        @auth
            <div class="user-greeting" style="margin-right: 15px;">
                Hi, {{ Auth::user()->name }}
            </div>
            <a href="{{ route('profile') }}" style="margin-right: 15px; text-decoration: none; color: #333;">
                <i class="fa-solid fa-user" style="font-size: 24px;"></i>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout" style="background: none; border: none; cursor: pointer;">
                    <i class="fa fa-sign-out-alt fa-lg"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" style="margin-right: 15px; text-decoration: none; color: #333;">
                <i class="fa-solid fa-user" style="font-size: 24px;"></i>
            </a>
        @endauth

    </div>
</header>