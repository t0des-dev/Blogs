<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Contact</title>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <h2>Contact Me</h2>
    <form  action="/contact" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-labael">Nom</label>
            <input type="text" name="name"
            value ="{{old('name')}}"
             class="form-control @error('name) is-invalid @enderror">
            @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
            @enderror
        </div>
         <div class="mb-3">
            <label class="form-labael">Message</label>
            <textarea name="message" class="form-control @error('message') is-invalid @enderror">
            {{old('message')}}

            </textarea>
            @error('message')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
        </div>
        <button type="submit" class="btn btn-success">Enovoyer</button>

    </form>

    @endsection
</body>
</html>