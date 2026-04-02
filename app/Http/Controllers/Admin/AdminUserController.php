<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    /**
     * Display a listing of admin users.
     */
    public function index(Request $request): Response
    {
        $admins = \App\Models\Admin::query()
            ->with('roles')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Users/Index', [
            'admins' => $admins,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new admin user.
     */
    public function create(): Response
    {
        $roles = \App\Models\Role::orderBy('name')->get(['id', 'name']);

        return Inertia::render('admin/Users/Create', [
            'roles' => $roles,
        ]);
    }

    /**
     * Store a newly created admin user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin_users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $admin = \App\Models\Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Assign roles
        if (!empty($validated['roles'])) {
            $admin->roles()->sync($validated['roles']);
        }

        return redirect()->route('admin.users.show', $admin)
            ->with('success', 'Admin user created successfully.');
    }

    /**
     * Display the specified admin user.
     */
    public function show(\App\Models\Admin $admin): Response
    {
        $admin->load('roles.permissions');

        return Inertia::render('admin/Users/Show', [
            'admin' => $admin,
        ]);
    }

    /**
     * Show the form for editing the specified admin user.
     */
    public function edit(\App\Models\Admin $admin): Response
    {
        $roles = \App\Models\Role::orderBy('name')->get(['id', 'name']);
        $admin->load('roles');

        return Inertia::render('admin/Users/Edit', [
            'admin' => $admin,
            'roles' => $roles,
        ]);
    }

    /**
     * Update the specified admin user.
     */
    public function update(Request $request, \App\Models\Admin $admin)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin_users,email,' . $admin->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'] ?? true,
        ];

        // Update password if provided
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $admin->update($data);

        // Sync roles
        if (isset($validated['roles'])) {
            $admin->roles()->sync($validated['roles'] ?? []);
        }

        return redirect()->route('admin.users.show', $admin)
            ->with('success', 'Admin user updated successfully.');
    }

    /**
     * Remove the specified admin user.
     */
    public function destroy(\App\Models\Admin $admin)
    {
        // Prevent deleting yourself
        if ($admin->id === auth('admin')->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $admin->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user deleted successfully.');
    }

    /**
     * Full-page form: create role and assign permissions.
     */
    public function createRole(): Response
    {
        return Inertia::render('admin/Users/RoleCreate', [
            'permissionModules' => $this->getPermissionModules(),
        ]);
    }

    /**
     * Full-page form: edit role and permissions.
     */
    public function editRole(Role $role): Response
    {
        $role->load(['permissions' => fn ($q) => $q->orderBy('group')->orderBy('name')]);

        return Inertia::render('admin/Users/RoleEdit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'description' => $role->description,
                'is_active' => (bool) $role->is_active,
                'permission_ids' => $role->permissions->pluck('id')->values(),
            ],
            'permissionModules' => $this->getPermissionModules(),
        ]);
    }

    /**
     * Display a listing of roles.
     */
    public function roles(Request $request): Response
    {
        $roles = \App\Models\Role::query()
            ->with('permissions')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $permissionModules = $this->getPermissionModules();

        return Inertia::render('admin/Users/Roles', [
            'roles' => $roles,
            'filters' => $request->only(['search']),
            'permissionModules' => $permissionModules,
        ]);
    }

    /**
     * Role detail: permissions grouped by module (RBAC).
     */
    public function showRole(Role $role): Response
    {
        $role->load(['permissions' => fn ($q) => $q->orderBy('group')->orderBy('name')]);
        $permissionModules = $this->getPermissionModules();

        return Inertia::render('admin/Users/RoleShow', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'description' => $role->description,
                'is_active' => (bool) $role->is_active,
                'permission_ids' => $role->permissions->pluck('id')->values(),
            ],
            'permissionModules' => $permissionModules,
        ]);
    }

    private function permissionModuleLabel(string $group): string
    {
        return match ($group) {
            'dashboard' => 'Dashboard',
            'users' => 'Users',
            'ads' => 'Ads',
            'categories' => 'Categories',
            'custom-fields' => 'Custom fields',
            'admin-users' => 'Admin users',
            'roles' => 'Roles & permissions',
            'settings' => 'Settings',
            'customers' => 'Customers',
            'wallets' => 'Wallets',
            'orders' => 'Orders',
            'pages' => 'Pages',
            'blogs' => 'Blogs',
            'content' => 'Content',
            'notifications' => 'Notifications',
            'packages' => 'Packages',
            'subscriptions' => 'Subscriptions',
            'locations' => 'Locations',
            'contact-submissions' => 'Contact submissions',
            'redirect-links' => 'Redirect links',
            'blacklists' => 'Blacklists',
            'car-models' => 'Car models',
            '' => 'General',
            default => Str::title(str_replace('-', ' ', $group)),
        };
    }

    /**
     * Store a newly created role.
     */
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = \App\Models\Role::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $role->permissions()->sync($validated['permission_ids'] ?? []);

        return redirect()
            ->route('admin.users.roles.show', $role)
            ->with('success', 'Role created successfully.');
    }

    /**
     * Update an existing role with permissions.
     */
    public function updateRole(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $role->permissions()->sync($validated['permission_ids'] ?? []);

        return redirect()
            ->route('admin.users.roles.show', $role)
            ->with('success', 'Role updated successfully.');
    }

    private function getPermissionModules()
    {
        $moduleOrder = [
            'dashboard',
            'users',
            'customers',
            'wallets',
            'orders',
            'categories',
            'custom-fields',
            'ads',
            'packages',
            'pages',
            'blogs',
            'content',
            'notifications',
            'subscriptions',
            'admin-users',
            'roles',
            'locations',
            'contact-submissions',
            'redirect-links',
            'blacklists',
            'car-models',
            'settings',
        ];

        return Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get(['id', 'name', 'group'])
            ->groupBy(fn ($p) => $p->group ?: '_general')
            ->map(function ($permissions, $groupKey) {
                $key = $groupKey === '_general' ? '' : $groupKey;

                return [
                    'key' => $key,
                    'label' => $this->permissionModuleLabel($key),
                    'permissions' => $permissions->map(fn ($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                    ])->values(),
                ];
            })
            ->values()
            ->sortBy(function ($module) use ($moduleOrder) {
                $idx = array_search($module['key'], $moduleOrder, true);

                return $idx !== false ? $idx : 99;
            })
            ->values();
    }
}

