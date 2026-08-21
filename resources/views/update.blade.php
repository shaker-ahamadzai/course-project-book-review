@extends('layout.app')

@section('page-title',"Edit Post")

@section('content')
<p class="text-2xl">Edit post</p>
<form action="{{ route('posts.update',['post' => $post->id]) }}" method="post">
    @csrf
    @method('PUT')
    @include("partials.inputs")
    <button class="bg-green-500 py-1 px-4 rounded-md mx-5 cursor-pointer" type="submit">Edit</button>
</form>

@endsection