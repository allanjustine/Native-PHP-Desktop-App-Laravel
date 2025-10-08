<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Native\Laravel\Facades\Notification;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return view('item',  [
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string'],
            'email'     => ['required', 'email:dns', 'lowercase', Rule::unique('users', 'email')],
            'password'  => ['required', 'min:6', 'max:16', 'string']
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => $request->password
        ]);

        return to_route('users.index')->with('message', "User {$user->name} created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('edit-user', [
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string'],
            'email'     => ['required', 'email:dns', 'lowercase', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => ['nullable', 'min:6', 'max:16', 'string']
        ]);

        $old_email = $user->email;

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = $request->password;
        }

        if ($user->isDirty('email')) {
            Notification::title('Your email changed')
                ->message("Your email was changed from {$old_email} to {$request->email}")
                ->show();
        }

        $user->save();

        return to_route('users.index')->with('message', "User {$user->name} updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return to_route('users.index')->with('message', "User {$user->name} deleted successfully");
    }
}
