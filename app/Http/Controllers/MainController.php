<?php

namespace App\Http\Controllers;

use App\Models\Post;
// use Illuminate\Auth\Access\Gate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index(): View
    {
        // get all posts and their authors from database
        $posts = Post::with('user')->get();

        // return view('home', ['posts' => $posts]);
        return view('home', compact('posts'));
    }

    public function update($id)
    {
        // update post

        $post = Post::find($id);

        // verify if the user is allowed to update the post
        if (Auth::user()->can('update', $post)) {
            echo "O usuário pode atualizar o post!";
        } else {
            echo "O usuário NÃO pode atualizar o post!";
        }
    }

    public function delete($id)
    {
        // delete post

        $post = Post::find($id);

        // verify if the user is allowed to delete the post
        if (Auth::user()->can('delete', $post)) {
            echo "O usuário pode deletar o post!";
        } else {
            echo "O usuário NÃO pode deletar o post!";
        }
    }

    public function create()
    {
        // create post

        // se o user pode ou não criar o post: 
        // if (Auth::user()->can('create', Post::class)) {
        //     // esse post serve para pode orientar quem pode realizar o metodo, pq ele pertence a classe dos post, na qual a view nao sabe
        //     echo "O usuário pode criar o post!";
        // } else {
        //     echo "O usuário NÃO pode criar o post!";
        // }

        // ------------------------------------------------------
        // $response = Gate::inspect('create', Post::class);

        // // se a resposta for permitido, ele vai apresentar o echo
        // if ($response->allowed()) {
        //     echo "Usuario pode criar um post";
        // } else {
        //     // se não ele faz a apresentação dessa mensagem
        //     echo $response->message();
        // }

        // ------------------------------------------------------
        $response = Gate::inspect('create', Post::class);
        if ($response->allowed()) {
            echo "Usuario pode criar um post";
        } else {
            // se não houver permissão, ele vai verficar se o status for igual a 403, ele vai fazer o abort 403 e mostrar a mensagem (resposta)
            if ($response->status() === 403) {
                abort(403, $response->message());
            }
        }
    }
}
