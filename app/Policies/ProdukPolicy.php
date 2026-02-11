<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Produk;

class ProdukPolicy
{
    /**
     * Determine whether the user can view any products.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role->name, ['admin', 'kasir'], true);
    }

    /**
     * Determine whether the user can view the product.
     */
    public function view(User $user, Produk $produk): bool
    {
        return in_array($user->role->name, ['admin', 'kasir'], true);
    }

    /**
     * Determine whether the user can create products.
     */
    public function create(User $user): bool
    {
        return $user->role->name === 'admin';
    }

    /**
     * Determine whether the user can update the product.
     */
    public function update(User $user, Produk $produk): bool
    {
        return $user->role->name === 'admin';
    }
}
