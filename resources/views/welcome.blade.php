<x-layout>

<x-navbar>
</x-navbar>
<main>

            @if (session("success"))
            <div class="alert alert-success">
                {{session("success")}}
            </div>
        @endif
        
        <x-sidebar></x-sidebar>
    <section class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-10 me-3 my-5">
                <div class="card">
                    <div class="d-flex profile pb-1">
                        <img class="profile-photo mx-2" src="https://picsum.photos/200/300" alt="">
                        <h3 class="mb-0 my-2">Andrea Pavarotti</h3>
                    </div>
                    <img class="photo-post" src="https://picsum.photos/200/300" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dicta magnam vitae fuga facilis deserunt animi, illum asperiores eveniet iure pariatur! Consequuntur placeat molestiae, magnam fugiat nesciunt quasi aut esse culpa.</p>
                         <li><i class="like fa-2x my-3 fa-solid fa-heart"></i></li>
                    </div>
                </div>
            </div>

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
                            <li><i class=" fa-2x my-3 fa-solid fa-heart"></i></li                                    
                                @endif
                                
                                
                           </button>
                           <span class="likes-count-{{$post->id}}">{{$post->likes->count()}}</span>
                    </div>
                </div>
            </div>
 
            @endforeach
        </div>

    </section>
    <div class="w-100 d-flex justify-content-center">
        <div class="add d-flex align-items-center justify-content-center p-2 ms-auto">
            <p class="mx-2 mb-0 fw-semibold">Aggiungi post</p>
           <a href="{{route("newpost")}}"><button class="new-post"><p class="fw-semibold mb-0"></p> <i class="fa-solid fa-plus"></i></button></a> 
        </div>
    </div>                              
</main>
</x-layout>