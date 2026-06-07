<x-layout>
    
    <x-navbar></x-navbar>
    
    <section class="add-post container">
        <div class="row">
            <div class="col-12 mt-5">
                @if ($errors->any())
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
                @endif
                <form action="{{route("posts.store")}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Titolo del post</label>
                        <input type="text" class="form-control @error('title') is-invalid  @enderror"
                        value="{{old("title")}}"
                        id="exampleInputEmail1" aria-describedby="emailHelp"
                        name="title"
                        id="title"
                        >
                        @error("title")     
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    {{-- Immagine: tab file / URL --}}
                    <div class="mb-3" x-data="{ tab: 'file' }">
                        <label class="form-label">Carica immagine</label>
                        
                        {{-- Switcher --}}
                        <div class="mb-2">
                            <button type="button"
                            @click="tab = 'file'"
                            :class="tab === 'file' ? 'btn btn-primary btn-sm' : 'btn btn-outline-secondary btn-sm'">
                            📁 Da Galleria
                        </button>
                        <button type="button"
                        @click="tab = 'url'"
                        :class="tab === 'url' ? 'btn btn-primary btn-sm' : 'btn btn-outline-secondary btn-sm'">
                        🔗 Da URL
                    </button>
                </div>
                
                {{-- Input file --}}
                <div x-show="tab === 'file'">
                    <input type="file"
                    name="image_file"
                    accept="image/*"
                    class="form-control @error('image_file') is-invalid @enderror">
                    @error('image_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                {{-- Input URL --}}
                <div x-show="tab === 'url'">
                    <input type="url"
                    name="image_url"
                    placeholder="https://esempio.com/immagine.jpg"
                    class="form-control @error('image_url') is-invalid @enderror"
                    value="{{ old('image_url') }}">
                    @error('image_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Descrizione</label>
                <textarea name="" class="w-100 desc" id="" cols="30" rows="10"></textarea>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">I'm a Human</label>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
</section>

</x-layout>