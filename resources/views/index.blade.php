@extends('layout.app')

@section('content')

<h1 class="bg-blue-400 text-black-300 p-4 text-3xl font-bold text-shadow-2xs text-shadow-emerald-50 text-center">Books shelf</h1>

<x-star-component />


<div class="flex items-center px-7 flex-col">

    <form method="get" action="{{route('books.index')}}">

        <div class="w-full px-4 flex items-center justify-between my-5 space-x-3">
            <input type="text" name="title" placeholder="Enter book title..." class="px-4 py-2 border w-full border-gray-400 outline-none rounded-xl h-10" autofocus value="{{request('title')}}">
            <input type="hidden" name="filter" value="{{request('filter')}}">
            <button type="submit" class="py-2 px-4  h-10 bg-gray-200 border border-gray-300 rounded-xl">Search</button>
            <a href="{{route('books.index')}}" class="py-2 px-4 rounded-xl bg-gray-200">Clear</a>
        </div>
    </form>

    @isset($books)

    @if(request('title') !== null)

    <div class="text-md text-gray-500">
        {{count($books)}} Books Found. for search <strong>" {{request('title')}} "</strong>
    </div>
    @endif
    @endisset
</div>

<a href="#" class="text-xl bg-gray-200 px-4 py-1 rounded-xl fixed bottom-8 right-5">&uparrow; Up</a>

<div class="flex items-center justify-center space-x-7">
    @php
    $filters = [
    '' =>'latest',
    'popular_last_month' => 'Popular Last Month',
    'popular_last_6months' => 'Popular Last 6 Months',
    'highest_rated_last_month' => 'Highest Rated Last Month',
    'highest_rated_last_6months' => 'Highest Rated Last 6 Month'
    ]
    @endphp

    @foreach($filters as $key => $label)
    <a href="{{route('books.index',['filter' => $key])}}" class="{{ request('filter') == $key ? 'text-gray-900 shadow-gray-400/80' : ''}} bg-gray-100 shadow-md shadow-gray-400/20 rounded-md py-2 px-4 hover:bg-gray-200 text-gray-500   ">{{$label}}</a>
    @endforeach
</div>

<ul class="mt-8 border-t-2">
    <p class="my-4 text-center text-2xl text-gray-600 font-semibold">Books Available {{count($books)}}</p>
    @forelse($books as $book)
    <li class="my-4">
        <div class="container mx-auto w-10/12 flex flex-wrap items-center justify-between px-8">
            <div class="w-full flex-grow sm:w-auto">
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('books.show',$book) }}" class="font-semibold hover:underline hover:underline-offset-5 text-xl}}">{{$book->title}}</a>
                    <span class="font-thin text-gray-500">{{$book->author}}</span>
                </div>
            </div>
            <div>
                <div class="font-semibold">{{ number_format($book->reviews_avg_rating,1) }}</div>
                <div class="font-semibold text-gray-500 text-sm">Out of {{$book->reviews_count}}</div>
            </div>
        </div>
    </li>
    @empty
    <div class="text-red-300 font-semibold text-2xl text-center">
        <div>
            No Books Available!
        </div>
        <div>
            <a href="{{route('books.index')}}" class="text-gray-700 hover:underline">Reset</a>
        </div>
    </div>
    @endforelse

</ul>
@endsection