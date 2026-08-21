@extends('layout.app')

@section('page-title',"create Post")

@section('content')
<p class="text-2xl">Create post</p>
<form action="{{ route('posts.store') }}" method="post">
    @csrf
    @include("partials.inputs")
    <button class="bg-green-500 py-1 px-4 rounded-md mx-5 cursor-pointer" type="submit">Create</button>
</form>

@endsection