<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('pages.dashboard.user.index', [
            'title' => 'Semua Pengguna',
            'user' => User::select('name', 'id', 'role', 'phone', 'company')
                ->orderByDesc('id')
                ->limit(5)
                ->paginate(50)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.dashboard.user.create', [
            'title' => 'Tambah Pengguna',

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest  $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('dashboard.user.index')
            ->withErrors('User berhasil ditambahkan.');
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
        return view('pages.dashboard.user.edit', [
            'title' => 'Edit Pengguna',
            'profile' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return back()->withErrors(['User berhasil diperbarui.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'error' => 'Anda tidak boleh menghapus akun sendiri.',
            ]);
        }

        if ($user->id === 1) {
            return back()->withErrors([
                'error' => 'Admin utama tidak boleh dihapus.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('dashboard.user.index')
            ->withErrors('User berhasil dihapus.');
    }
}
