<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;


// criou uma classe que fica associada aos posts e aos users
class PostPolicy
{

    // ai vem esses metodos (pode ter qualquer outro metodo tambem)

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Post $post): bool
    {
        return ($user->role === 'admin' || $user->id === $post->user_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->role !== 'visitor') {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    // cada metodo, sera definido o ""gate"" no policy
    public function update(User $user, Post $post): bool
    {
        // vai criar a logica toda que quizer
        return $user->id === $post->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'admin';
        // return $user->id === $post->user_id; <= esse metodo se encaixaria se o requisito fosse que o dono do post poderia deletar seu post (apenas o dele)
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return true;
    }
}
