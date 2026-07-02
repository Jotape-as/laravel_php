@extends('layouts.app')

@section('content')

    @if(auth()->check())
        <div class="card">
            <h2>Criar Novo Post</h2>

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="conteudo">O que você está pensando?</label>
                    <textarea name="conteudo" id="conteudo" rows="5" placeholder="Escreva seu post aqui..." required>{{ old('conteudo') }}</textarea>

                    @error('conteudo')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit">Publicar Post</button>
                <a href="{{ route('posts.index') }}" class="btn-cancelar">Cancelar</a>
            </form>
        </div>
    @endif

    @if ($posts->isEmpty())
        <div style="background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; text-align: center; border-radius: 12px; margin-top: 20px;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🎵</div>
            <h2>Nenhum post por aqui...</h2>
        </div>
    @else

        <div class="songs-list">
            @foreach ($posts as $index => $post)
                <div class="song-item">

                    <div class="song-details">
                        <span class="song-index">{{ $index + 1 }}</span>

                        <div>
                            <span class="song-title">{{ $post->conteudo }}</span>

                            <div class="song-album-info">
                                Autor:
                                {{ $post->user ? $post->user->name : 'Desconhecido' }}

                                @if(auth()->check() && auth()->id() === $post->user_id)
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Deletar</button>
                                    </form>

                                    <a href="{{ route('posts.edit', $post) }}">Editar</a>
                                @endif
                            </div>

                            {{-- Formulário de comentário --}}
                            @auth
                                <form action="{{ route('comentarios.store') }}" method="POST" style="margin-top:15px;">
                                    @csrf

                                    <input type="hidden" name="post_id" value="{{ $post->id }}">

                                    <textarea name="conteudo" rows="2" placeholder="Escreva um comentário..." required></textarea>

                                    <button type="submit">Comentar</button>
                                </form>
                            @endauth

                            {{-- Lista de comentários --}}
                            @foreach($post->comentarios as $comentario)
                                <div style="margin-top:10px; padding:10px; border-left:3px solid #ccc;">

                                    <strong>{{ $comentario->user->name }}</strong><br>

                                    {{ $comentario->conteudo }}

                                    @if(auth()->check() && auth()->id() == $comentario->user_id)

                                        <form action="{{ route('comentarios.destroy', $comentario) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit">Deletar Comentário</button>
                                        </form>

                                    @endif

                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    @endif

@endsection