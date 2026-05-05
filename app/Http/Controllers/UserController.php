<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller {

    public function index() {
        $users = User::all();
    return view('users.index', compact('users')); 

    }

    public function create() {
        return view('users.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'birth' => 'required|date'
        ]);

        User::create($request->all());

        return redirect('/');
    }

    public function show(string $id) {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function edit(string $id) {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id) {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$id",
            'birth' => 'required|date'
        ]);

        $user->update($request->all());

        return redirect('/');
    }

    public function destroy(string $id) {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/');
    }
}