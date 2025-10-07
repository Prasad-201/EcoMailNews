<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $slug)
    {
        if(auth()->user()->slug != $slug) {
            abort(403);
        }

        if($request->ajax()) 
        {
            return view('author.profile.edit', [
                'user' => auth()->user(),
            ]);
        }

        return view('author.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     *
     * @param  \App\Http\Requests\ProfileUpdateRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ProfileUpdateRequest $request, $slug)
    {
        $user = User::where('slug', $slug)->first();
        if(auth()->user()->slug != $user->slug) {
            abort(403);
        }

        $validated = $request->validated();

        $user->fill($validated);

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

        $updated = $user->save();

        if($request->ajax()) 
        {
            if($updated)    return 1;
            return 0;
        }
        
        if($updated) {
            return Redirect::route('author.profile.edit', auth()->user()->slug)->with('status', 'profile-updated');
        }
        else {
            return Redirect::route('author.profile.edit', auth()->user()->slug)->with('status', 'profile-update-failed');
        }
    }

    /**
     * Delete the user's account.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
