@extends('layouts.public')

@section('content')
    {{--
        Layout responsivo do feed:
          - >= 1024px (lg): 3 colunas — Sugestões | Posts | Resumo
          - 768–1023px (md): 2 colunas — Posts (8) | Sugestões + Resumo empilhados (4)
          - < 768px: 1 coluna — Posts, Sugestões, Resumo

        O posicionamento é feito por grid placement explícito (col-start/row-start),
        então o DOM continua com uma única instância de cada componente.
    --}}
    <div class="w-full px-4">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-12 md:grid-rows-[auto_auto] lg:grid-rows-[auto] lg:gap-8">
            <main class="order-1 lg:order-2 md:col-span-8 md:col-start-1 md:row-start-1 md:row-span-2 lg:col-span-6 lg:col-start-4 lg:row-start-1 lg:row-span-1">
                <x-feed.posts :posts="$posts" />
            </main>

            <aside class="order-2 lg:order-1 md:col-span-4 md:col-start-9 md:row-start-1 lg:col-span-3 lg:col-start-1 lg:row-start-1">
                <x-feed.suggestions :suggestedUsers="$suggestedUsers" />
            </aside>

            <aside class="order-3 md:col-span-4 md:col-start-9 md:row-start-2 lg:col-span-3 lg:col-start-10 lg:row-start-1">
                <x-feed.resume :userPosts="$userPosts" :followersCount="$followersCount" :followingCount="$followingCount" />
            </aside>
        </div>
    </div>
@endsection
