<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Noveau Post</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
  
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{route('posts.store')}}" method="POST">
        @csrf 
        <div class="mb-3">
            <label for="" class="form-label"> Nom</label>
            <input type="text" class="form-control" name="username" value="{{ old('username') }}">
        </div>
        
        <div class="mb-3">
            <label for="" class="form-label"> Titre</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}">
        </div>
        <div class="mb-3">
            <label for="" class="form-label"> Contenue</label>
            <textarea name="content" id="" class="form-control">{{ old('content') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Save</button>


    </form>


    @endsection
    
</body>
</html>