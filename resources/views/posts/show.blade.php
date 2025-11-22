@extends('layouts.app')

@section('titulo')
    {{ $post->titulo }}
@endsection

@section('contenido')
    <div class=" container mx-auto md:flex">
        <div class=" md:w-1/2">
            <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="Imagen Post {{ $post->titulo }}" alt="Imagen post">
            
            <div class=" p-3 flex items-center gap-4">
                @auth()
                    <livewire:like-post :post="$post" />
                @endauth
            </div>

            <div class="">
                <p class="font-bold">{{ $post->user->username }}</p>
                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                <p class="mt-5">{{ $post->descripcion }}</p>
            </div>

            @auth{{-- Solo los usuarios con login pueden ver el boton de eliminar --}}
                @if ($post->user_id === auth()->user()->id){{-- Solo el usuario de la publicacion puede aliminar lo  --}}
                    <form action="{{ route('post.destroy', $post) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <input 
                            type="submit"
                            value="Eliminar publicacion"
                            class="bg-red-500 hover:bg-red-600 p-2 rounded text-white font-bold mt-4 cursor-pointer"
                        />
                    </form>
                @endif
            @endauth
        </div>

        <div class=" md:w-1/2 p-5">
            
            <div class=" shadow bg-white p-5 mb-5">
                
                @auth()
                <p class="text-xl font-bold mb-4 text-center">Agrega un Nuevo Comentario</p>
                    @if (session('mensaje'))
                        <div class=" bg-green-500 p-2 rounded-lg mb-6 text-white text-center uppercase font-bold">
                            {{ session('mensaje') }}    
                        </div>
                    @endif

                    <form action="{{ route('comentarios.store', ['post' => $post, 'user' => $user]) }}" method="POST">
                        @csrf
                        <div class=" mb-5">
                            <label for="comentario" class="mb-2 block uppercase text-gray-500 font-bold">Añade un Comentario</label>
                            <textarea 
                                class="@error('name') border-red-500 @enderror border p-3 w-full rounded-lg" 
                                id="comentario" 
                                name="comentario" 
                                placeholder="Agrega un Comentario"
                            ></textarea>
                            @error('comentario')
                                <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <input class=" bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full text-white rounded-lg p-3" type="submit" value="Comentar">
                    </form>
                @endauth

                <div class="bg-white shadow mb-5 max-h-96 overflow-y-scroll mt-10">
                    @if ($post->comentarios->count())
                        @foreach ($post->comentarios as $comentario)
                            <div class="p-5 border-gray-300 border-b">
                                <a class="font-bold" href="{{ route('post.indexdashboard', $comentario->user) }}">{{$comentario->user->username}}</a>
                                <p>{{ $comentario->comentario }}</p>
                                <p class="text-sm text-gray-500">{{ $comentario->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="p-10 text-center">No hay comentarios aún</p>
                    @endif
                </div>
            </div>
        </div>
        

        
    </div>
@endsection