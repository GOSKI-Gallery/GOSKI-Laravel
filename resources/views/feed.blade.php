@extends('layouts.public')

@section('content')
    <div class="w-full px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            <aside class="lg:col-span-3 order-2 lg:order-1">
                <x-feed.suggestions :suggestedUsers="$suggestedUsers" />
            </aside>

            <main class="lg:col-span-6 order-1 lg:order-2">
                <x-feed.posts :posts="$posts" />
            </main>

            <aside class="lg:col-span-3 order-3 lg:order-3">
                <x-feed.resume :userPosts="$userPosts" :followersCount="$followersCount" :followingCount="$followingCount" />
            </aside>
        </div>
    </div>
@endsection
