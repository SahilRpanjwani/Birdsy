// resources/views/followers/index.blade.php
<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <h2 class="text-2xl font-bold mb-4">{{ $user->name }}'s Followers</h2>
        
        <div class="space-y-4">
            @foreach($followers as $follower)
                <div class="flex items-center justify-between p-4 bg-white rounded-lg shadow">
                    <div class="flex items-center">
                        <img src="{{ $follower->profile_photo_url }}" class="h-10 w-10 rounded-full">
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold">{{ $follower->name }}</h3>
                            <p class="text-gray-500">{{ '@' . $follower->username }}</p>
                        </div>
                    </div>
                    
                    @if(auth()->id() !== $follower->id)
                        @if(auth()->user()->following->contains($follower))
                            <form action="{{ route('unfollow', $follower) }}" method="POST">
                                @csrf
                                <button class="bg-red-500 text-white px-4 py-2 rounded-full">Unfollow</button>
                            </form>
                        @else
                            <form action="{{ route('follow', $follower) }}" method="POST">
                                @csrf
                                <button class="bg-blue-500 text-white px-4 py-2 rounded-full">Follow</button>
                            </form>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
        
        {{ $followers->links() }}
    </div>
</x-app-layout>