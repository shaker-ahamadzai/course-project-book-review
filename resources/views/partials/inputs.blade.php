<div class="flex items-center gap-3">
    <label for="title" class="font-semibold">Enter the title</label>
    <input type="text" id="title" value="{{old('title',optional($post ?? null)->title)}}" name="title" class="py-1 px-2 border">
    @error('title')
    <p class="text-red-500">
        {{$message}}
    </p>
    @enderror
</div>
<div class="">
    <label for="content" class="font-semibold">Enter the content</label>
    <textarea name="content" id="content" class="border">{{old('content',optional($post ?? null)->content)}}</textarea>
    @error('content')
    <p class="text-red-500">
        {{$message}}
    </p>
    @enderror
</div>