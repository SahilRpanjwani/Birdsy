// resources/views/hashtags/show.blade.php
<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <h2 class="text-2xl font-bold mb-4">#{{ $hashtag->name }}</h2>
        
        <div class="space-y-4">
            @foreach($posts as $post)
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <img src="{{ $post->user->profile_photo_url }}" class="h-10 w-10 rounded-full">
                        <div class="ml-4">
                            <h3 class="font-semibold">{{ $post->user->name }}</h3>
                            <p class="text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <p class="mt-4">{{ $post->content }}</p>
                </div>
            @endforeach
        </div>
        
        {{ $posts->links() }}
    </div>
</x-app-layout>