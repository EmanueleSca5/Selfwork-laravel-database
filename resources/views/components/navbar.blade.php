<nav>
    <div class="container-fluid">
        <div class="row col-12 w-100 text-white">
            <ul class="d-flex justify-content-between my-3 w-100">
                @auth
                <form action="{{route("logoutUser")}}" method="POST">

                    <li class="fw-semibold fs-4 ms-3 b-custom"><button type="submit" class="b-custom">Logout</button></li>
                </form>

                    @else
                <a href="{{route("login")}}"><li class="fw-semibold fs-4 ms-3 b-custom"><button class="b-custom">Login</button></li></a>

                @endauth
                <a class="b-custom" href="{{route("registerForm")}}"><li class="fw-semibold b-custom">Register</li></a>
                <a class="b-custom" href="{{route("home")}}"><li class="fw-semibold me-3 b-custom">Post</li></a>
            </ul>
        </div>
    </div>
</nav>