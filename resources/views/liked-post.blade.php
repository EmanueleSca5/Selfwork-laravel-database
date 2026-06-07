<x-layout>
    <x-navbar></x-navbar>
    
<x-sidebar></x-sidebar>
    <section class="container-fluid">
        <div class="row justify-content-center">

    @foreach ($posts as $post)
    <div class="col-10 me-3 my-5">
        <div class="card">
            
            <div class="d-flex profile pb-1">
                <img class="profile-photo mx-2" src="https://picsum.photos/200/300" alt="">
                <h3 class="mb-0 my-2">{{$post->user->name}}</h3>
            </div>
            <img class="photo-post" src="{{$post->image}}" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">{{$post->title}}</h5>
                <p class="card-text">{{$post->description}}</p>
                <button type="submit" class="like" data-post-id="{{$post->id}}"
                    data-logged="{{auth()->check() ? "true" : "false"}}"
                    data-url="{{route("toggleLike" , $post->id)}}" > 
                    
                    @if ($post->isLikedByUser())
                    <li><i class=" fa-2x my-3 fa-solid fa-heart text-danger"></i></li>
                    @else
                    <li><i class=" fa-2x my-3 fa-solid fa-heart"></i></li>                                    
                    @endif
                    
                    
                    <span class="likes-count-{{$post->id}}">{{$post->likes->count()}}</span>
                </button>
            </div>
        </div>
    </div>
    
    @endforeach
            </div>

    </section>

</x-layout>