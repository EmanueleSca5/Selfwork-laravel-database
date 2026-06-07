<x-layout>

        @if (request()->query("message"))
         <div class="alert alert-warning">
        {{ request()->query('message') }}
    </div>
        @elseif(session("message"))
           <div class="alert alert-warning">
        {{ session('message') }}
    </div>
            
        @endif

        @if (session("success"))
            <div class="alert alert-success">
                {{session("success")}}
            </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
                @endif

                <h2>LOGIN</h2>
<form action="{{route("loginUser")}}" method="POST">
    @csrf
      <div class="mb-3">
    <label for="name" class="form-label">Nome e Cognome</label>
    <input type="name" class="form-control" id="exampleInputname1" aria-describedby="nameHelp"
    name="name"
    id="name"
    value="{{old("name")}}">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
    
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
    name="email"
    id="email"
    value="{{old("email")}}">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1"
    name="password"
    id="password">
  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Conferma Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1"
    name="password.confirmation"
    id="password.confirmation">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
<div class="d-flex">
    <p class="fs-3">Non sei ancora registrato? Registrati</p>
    <button><a href="{{route("registerForm")}}">Registrati</a></button>
</div>

</x-layout>