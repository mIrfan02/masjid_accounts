<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\AuditLog;
use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%')->orWhere('email', 'like', '%' . $request->search . '%'))
            ->orderBy('name')
            ->paginate(20)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($this->allowedRoles($request->roles));
        }

        AuditLog::record('created', $user, [], $user->toArray());
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('name')->toArray();
        return view('users.edit', compact('user', 'roles', 'userRoles'));
    }

    public function update(UserRequest $request, User $user)
    {
        $oldValues = $user->toArray() + ['special_access' => $user->getDirectPermissions()->pluck('name')->all()];
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_active' => $request->boolean('is_active', true),
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        if ($request->has('roles')) {
            $user->syncRoles($this->allowedRoles($request->roles));
        }

        // Special access can only be approved by the Super Admin
        if ($request->has('special_access_present') && auth()->user()->hasRole('super-admin')) {
            $special = array_intersect(
                (array) $request->input('special_access', []),
                array_keys(RolesAndPermissionsSeeder::SPECIAL_ACCESS)
            );
            $user->syncPermissions(array_values($special));
        }

        AuditLog::record('updated', $user, $oldValues, $user->fresh()->toArray() + ['special_access' => $user->getDirectPermissions()->pluck('name')->all()]);
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        AuditLog::record('deleted', $user, $user->toArray(), []);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status updated.');
    }

    // Only a Super Admin may give someone the super-admin role
    private function allowedRoles(array $roles): array
    {
        if (auth()->user()->hasRole('super-admin')) return $roles;
        return array_values(array_diff($roles, ['super-admin']));
    }
}
