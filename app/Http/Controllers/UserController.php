<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $search = request('search');
        $user = User::select('id', 'role_id', 'name', 'username', 'email')
            ->with('role:id,name')
            ->when($search, function ($q) use ($search) {
                    $keywords = explode(' ', trim($search));

                    $q->where(function ($q2) use ($keywords) {
                        foreach ($keywords as $word) {
                            $q2->orWhere('name', 'like', "%{$word}%")
                            ->orWhere('username', 'like', "%{$word}%")
                            ->orWhereHas('role', function ($role) use ($word) {
                                $role->where('name', 'like', "%{$word}%");
                            });
                        }
                    });
                })
            ->paginate(10);

        $totalUser = User::count();
        $totalAdmin = User::where('role_id', 1)->count();
        $totalEmployee = User::where('role_id', 2)->count();

        return view('profile.index', compact('user', 'totalUser', 'totalAdmin', 'totalEmployee'));
    }

    public function show()
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            abort(403);
        }

        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string',
            'username' => 'required|string',
            'email' => 'required|email',
        ]);

        DB::beginTransaction();
        try {
            $user->update([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function passwordForm()
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            abort(403);
        }

        return view('profile.password', compact('user'));
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            abort(403);
        }

        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|different:current_password|confirmed',
            'new_password_confirmation' => 'required',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',

            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
            'new_password.different' => 'Password baru harus berbeda dengan password lama.',

            'new_password_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            $user->update([
                'password' => Hash::make($request['new_password']),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $roles = Role::select('id', 'name')->get();

        return view('profile.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'required|numeric',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:8|unique:users,password',
            'email' => 'required|email',
        ]);

        DB::beginTransaction();
        try {
            User::create([
                'name' => $request->name,
                'role_id' => $request->role_id,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'email' => $request->email,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil disimpan.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }
}
