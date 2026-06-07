<div class="col-1 text-black">
            <ul class="sidebar d-flex flex-column align-items-end ">
                <li><i class="fa-2x my-3 fa-solid fa-circle-user"></i></li>
                <li><i class="fa-2x my-3 fa-solid fa-message"></i></li>
                <a href="{{ request()->routeIs("likedPost") ? route("home") : route("likedPost")}}">
                    @if (request()->routeIs("likedPost"))
                    <li><i class="fa-2x my-3 fa-solid red fa-heart"></i></li>
                        @else
                    <li><i class="fa-2x my-3 fa-solid black fa-heart"></i></li>

                    @endif
                </a>
                <li><i class="fa-2x my-3 fa-solid fa-gear"></i></li>
            </ul>
        </div>