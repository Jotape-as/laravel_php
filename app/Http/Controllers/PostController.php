<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Musica;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Exibe a listagem de todos os posts.
     */
    public function index()
    {
        // Carrega o autor do post e os comentários com seus respectivos autores
        $posts = Post::with(['user', 'comentarios.user'])->get();

        return view('posts.index', compact('posts'));
    }

    /**
     * Salva o novo post no banco de dados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'conteudo' => 'required|string|max:1000',
        ], [
            'conteudo.required' => 'O campo conteúdo é obrigatório.',
            'conteudo.max' => 'O post não pode ter mais de 1000 caracteres.',
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'conteudo' => $request->conteudo,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post criado com sucesso!');
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(Post $post)
    {
        $post = Post::findOrFail($post->id);

        if ($post->user_id != auth()->id()) {
            return redirect()->route('posts.index')->with('error', 'Não foi possível realizar a operação');
        }

        return view('posts.edit', compact('post'));
    }

    /**
     * Atualiza o post.
     */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id != auth()->id()) {
            return redirect()->route('posts.index')->with('error', 'Não foi possível realizar a operação');
        }

        $request->validate([
            'conteudo' => 'required|string|max:1000',
        ]);

        $post->update([
            'conteudo' => $request->conteudo,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post atualizado com sucesso!');
    }

    /**
     * Remove o post.
     */
    public function destroy(Request $request, Post $post)
    {
        if ($post->user_id != auth()->id()) {
            return redirect()->route('posts.index')->with('error', 'Não foi possível realizar a operação');
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deletado com sucesso!');
    }
}