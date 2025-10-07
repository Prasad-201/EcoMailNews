<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::orderBy('firstname')->orderBy('lastname')->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProfileUpdateRequest $request)
    {
        
        $validated = $request->validated();

        $user = new User($validated);
        $user->type = $validated['type'];
        $user->email_verified_at = null;
        
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ]);

        if($validated['avatar']) 
        {
            $path = $validated['avatar']->store('public/users/images/profile');
            if($path){
                $user->avatar = str_replace("public","",$path);
            }
        }

        $saved = $user->save();

        if($saved) return 1;

        return response('User Registration Failed!', 500);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if($request->ajax()) 
        {
            $user = User::where('id', $id)->first();
            
            $view = view('admin.users.partials.show', compact('user'))->render();
            return $view;
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProfileUpdateRequest $request, User $user)
    {
        $validated = $request->validated();

        $user->fill($validated);
        $user->type = $validated['type'];

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if($validated['password']) {
            $user->forceFill([
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($request->user));
        }

        if($validated['avatar']) 
        {
            $path = $validated['avatar']->store('public/users/images/profile');
            if($path){
                $user->avatar = str_replace("public","",$path);
            }
        }

        $saved = $user->save();

        if($saved) return 1;

        return response('User Profile Update Failed!', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
		if(User::destroy($id)) return 1;

        return response('Deletion failed!', 500);
    }
}
