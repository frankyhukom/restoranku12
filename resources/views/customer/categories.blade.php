@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center">Menu Kategori</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($categories as $category)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-2">{{ $category->cat_name }}</h2>
            <p class="text-gray-600 dark:text-gray-300">{{ $category->description }}</p>
            <div class="mt-4">
                <a href="{{ route('category.show', $category->id) }}" class="text-blue-600 hover:text-blue-800">Lihat Item</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection