<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tous les postes</title>
</head>
<body>
    @extends('layouts.app')

    @section('content')
      <div class="mb-3">
        <a href="{{route('posts.create')}}" class="btn btn-primary">Noveau Post</a>

    </div>

    <table class="table table-borded">
        <thead>
            <th>Autheur</th>
            <th>Titre</th>
            <th>Contenue</th>
            <th>Operation</th>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{$post->username}}</td>
                <td>{{$post->title}}</td>
                <td>{{$post->content}}</td>

                <td>
                    <a href="{{route('posts.edit', $post->id)}}" class="btn btn-primary">Edit</a>

                    <form action="{{ route('posts.destroy', $post->id) }}"
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('هل تريد الحذف؟')" 
                                            class="btn btn-danger btn-sm">
                                        🗑️ حذف
                                    </button>
                                </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>


    @endsection
    
</body>
</html>