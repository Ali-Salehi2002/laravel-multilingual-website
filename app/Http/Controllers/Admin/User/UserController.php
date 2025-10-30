<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Rules\Recaptcha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
  
    public function index()
    {
        $users = User::query();

        if ($keyword = request('search')) {
            $users->where('email', 'LIKE', "%{$keyword}%")->orWhere('name', 'LIKE', "%{$keyword}%")->orWhere('id', $keyword);
        }


        if (\request('admin')) {
            $this->authorize('show-staff-users');
            $users->where('is_superuser', 1)->orWhere('is_staff', 1);
        }

        if (Gate::allows('show-staff-users')) {
            if (\request('admin')) {
                $users->where('is_superuser', 1)->orWhere('is_staff', 1);
            }
        } else {
            $users->where('is_superuser', 0)->orWhere('is_staff', 0);
        }

        $users = $users->latest()->paginate(20);
        return view('admin.helpers-data.users.all' , compact('users'));
    }


    public function create()
    {
        return view('admin.helpers-data.users.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data);

        if($request->has('verify')) {
            $user->markEmailAsVerified();
        }

        return redirect(route('users.index'));
    }

    
    public function edit(User $user)
    {
        return view('admin.helpers-data.users.edit' , compact('user'));
    }


    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'is_staff' => ['boolean'],
        ]);

        if(! is_null($request->password)) {
            $request->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $data['password'] = $request->password;
        }

        $user->update($data);

        if($request->has('verify')) {
            $user->markEmailAsVerified();
        }

        return redirect(route('users.index'));
    }

 
    public function destroy(User $user)
    {
        // Prevent deleting user with related records
        if ($user->dailyReports()->exists() || 
            $user->truckMixerInspections()->exists() ||
            $user->dailyMachinaryBreakdowns()->exists() ||
            $user->dailyMachineries()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این کاربر دارای سوابق فعالیت است.');
            return back();
        }

        // Prevent deleting the last admin
        if ($user->is_superuser) {
            $adminCount = User::where('is_superuser', 1)->count();
            if ($adminCount <= 1) {
                alert()->error('خطا', 'امکان حذف آخرین مدیر سیستم وجود ندارد.');
                return back();
            }
        }

        $user->delete();
        
        alert()->success('موفق', 'کاربر با موفقیت حذف شد.');
        return back();
    }
}
