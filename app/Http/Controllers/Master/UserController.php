<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Level;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $users = User::with('level')->latest()->paginate(10);
        $levels = Level::all();
        
        if ($request->ajax()) {
            return view('master.users.table', compact('users'))->render();
        }

        return view('master.users.index', compact('users', 'levels'));
    }

    public function create()
    {
        $levels = Level::all();
        return view('master.users.create', compact('levels'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $user = User::create($data);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pengguna berhasil ditambahkan!', 'user' => $user]);
        }

        return redirect()->route('master.users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $levels = Level::all();
        return view('master.users.edit', compact('user', 'levels'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pengguna berhasil diperbarui!']);
        }

        return redirect()->route('master.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pengguna berhasil dihapus!']);
        }

        return redirect()->route('master.users.index')->with('success', 'User deleted successfully.');
    }
}
