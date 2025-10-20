<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_superuser',
        'is_staff'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
  
       public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function isSuperUser()
    {
        return $this->is_superuser;
    }

    public function isStaffUser()
    {
        return $this->is_staff;
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
    
    public function hasAnyPermissionInTree(Permission $permission)
    {
        $allPermissions = collect([$permission->id]);
        $this->collectChildrenPermissions($permission, $allPermissions);

        // Check if the user has any of these permissions
        return $this->permissions()->whereIn('permissions.id', $allPermissions)->exists();
    }

    protected function collectChildrenPermissions(Permission $permission, &$collection)
    {
        foreach ($permission->children as $child) {
            if (!$collection->contains($child->id)) { // prevent duplicates / loops
                $collection->push($child->id);
                if ($child->children->isNotEmpty()) {
                    $this->collectChildrenPermissions($child, $collection);
                }
            }
        }
    }

    public function getAuthIdentifierName()
    {
        return 'name'; // use name for login instead of email
    }

}
