<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="w-full mt-1 rounded-md shadow-sm border-gray-300" value="{{ old('title', $post->title) }}">
                            <div class="mb-4">
                            <label for="featured_image">Featured Image</label>
                            <input type="file" name="featured_image" id="featured_image" class="w-full mt-1">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="w-full mt-1 rounded-md shadow-sm border-gray-300" value="{{ old('category_id', $post->category_id) }}">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="content">Content</label>
                            <textarea name="content" id="content" rows="10" class="w-full mt-1 rounded-md shadow-sm border-gray-300">{{ old('content', $post->content) }}</textarea>
                        </div>
                        
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Save Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>