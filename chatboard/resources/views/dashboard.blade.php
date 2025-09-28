<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{-- If viewing posts by tag, show the tag name --}}
            @if (isset($tag))
                {{ __('Posts tagged with: ') . $tag->name }}
            @else
                {{ __('Dashboard') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="mb-6">
                        @csrf
                        <textarea name="body" rows="3" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="What's on your mind?"></textarea>
                        
                        <div class="mt-2">
                            <label for="image" class="block text-sm font-medium text-gray-700">Upload Image</label>
                            <input type="file" name="image" id="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100"/>
                        </div>
                        
                        <div class="mt-2">
                            <label for="tags" class="block text-sm font-medium text-gray-700">Tags (comma-separated)</label>
                            <input type="text" name="tags" id="tags" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g., food, travel, tech">
                        </div>

                        <x-primary-button class="mt-4">{{ __('Post') }}</x-primary-button>
                    </form>

                    <div class="space-y-4">
                        @foreach ($posts as $post)
                            <div class="p-4 border rounded-lg">
                                <div class="flex items-center mb-2">
                                    <p class="font-bold">{{ $post->user->name }}</p>
                                    <p class="ml-2 text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('posts.show', $post) }}" class="hover:underline">
                                    <p>{{ $post->body }}</p>
                                </a>
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post image" class="mt-2 rounded-lg max-w-sm">
                                @endif
                                <div class="mt-2">
                                    @foreach($post->tags as $tag)
                                        <a href="{{ route('tags.show', $tag) }}" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#{{ $tag->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>