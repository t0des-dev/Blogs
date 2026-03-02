<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Categorie</title>

</head>
<body>
    @extends('layouts.app')

    @section('content')
    <form action="{{route('categories.store')}}" method="POST">
        @csrf 
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Description</label>
            <textarea name="description" class="form-control" id=""></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>


    </form>



    @endsection
    
</body>
</html>