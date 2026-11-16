<?php

namespace App\Policies;

use App\Models\PickUpPoint;
use App\Models\Admin;
use Illuminate\Auth\Access\Response;

class PickUpPointPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PickUpPoint $pickUpPoint): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $user, PickUpPoint $pickUpPoint): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $user, PickUpPoint $pickUpPoint): bool
    {
        return true;
    }
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PickUpPoint $pickUpPoint): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PickUpPoint $pickUpPoint): bool
    {
        return false;
    }
}
