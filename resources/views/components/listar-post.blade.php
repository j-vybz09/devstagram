<div>
    @if($posts->count())
        <div class=" grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($posts as $post)
                <div class="">
                    <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                        <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="Imagen Post {{ $post->titulo }}">
                    </a>

                    <h1 class=" text-center font-bold mt-2">{{ $post->titulo }}</h1>
                    {{-- <p class=" text-center font-light mt-2">{{ $post->descripcion }}</p> --}}
                </div>
            @endforeach
        </div>
            
        <div class="my-10">
            {{ $posts->links() }}
        </div>
    @else
        <p class="text-center">No hay posts, sigue a alguien para poder mostrar sus posts</p>
    @endif
</div>