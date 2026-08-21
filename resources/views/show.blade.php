@extends('layout.app')


@section('content')
<div class="mb-4 px-12 py-10">
    <h1 class="sticky top-5 mb-2 text-2xl text-center">Book Title: "{{$book->title}}"</h1>
    <div>

        <div>
            <div class="mb-4 text-lg text-gray-500 font-semibold">
                By:
                <em class="text-2xl text-gray-700">
                    "{{$book->author}}"
                </em>
            </div>
            <div class="flex items-center">
                <div class="mr-2 text-sm font-medium text-slate-700">
                    {{number_format($book->reviews_avg_rating,1)}}
                </div>
                <span class="text-sm text-gray-500">
                    {{$book->reviews_count}} {{Str::plural('review',$book->reviews_count)}}
                </span>
            </div>
        </div>
    </div>

    <div class="text-xl my-8 text-gray-500 ">
        @isset($book->reviews)
        <div>There are {{count($book->reviews)}} reviews</div>
        @endisset
    </div>

    <h2 class="mb-4 text-xl font-semibold my-10">Reviews</h2>

    <ul>
        @forelse($book->reviews as $review)
        <li class="mb-4 border-b border-b-gray-200 py-3">
            <div>
                <div class="mb-2 flex flex-center justify-between">
                    <div class="font-semibold">
                        {{$review->rating}}
                    </div>
                    <div class="text-gray-400">
                        {{$review->created_at->format('M j, Y')}}
                    </div>
                </div>
                <p class="text-gary-700">
                    {{$review->review}}
                </p>
            </div>
        </li>
        @empty
        <li class="text-center my-8 text-xl text-gray-500">
            No reviews for this book!
        </li>
        @endforelse
    </ul>

    <div class="flex items-baseline gap-4 mt-5 p-3">
        <a href="{{ route('books.index') }}" class="font-semibold text-blue-400">&larr; Go to books</a>

        <a href="{{route('books.edit',['book'=>$book->id])}}" class="font-semibold text-green-400 border border-green-400 py-.5 px-4 rounded-sm active:text-green-300">Edit</a>

        <form action="{{ route('books.destroy',['book'=>$book->id]) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="cursor-pointer font-semibold text-red-400 border border-red-400 py-.5 px-4 rounded-sm active:text-red-300" type="submit">Delete</button>
        </form>
    </div>
</div>

@endsection