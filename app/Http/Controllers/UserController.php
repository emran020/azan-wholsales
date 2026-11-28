<?php

namespace App\Http\Controllers;

use App\Constants\PrimaryRolePlay;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update', 'activeInactive']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy', 'activeInactive']]);
    }
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $roles = Role::all();
        $users = User::where('is_deleted', 0)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate($perPage);
        $warehouse = Warehouse::where('status', 1)->get();
        $primaryRolePlay = PrimaryRolePlay::values();
        return view('admin.pages.people.users.index', compact('users', 'roles', 'warehouse', 'primaryRolePlay'))
            ->with('i', ($request->input('page', 1) - 1) * $perPage);
    }

    public function create()
    {
        // $roles = Role::pluck('name', 'name')->all();
        $roles = Role::all();
        return view('admin.pages.people.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            //here phone & email is unique for status 1
            'phone' => 'required|unique:users,phone,NULL,id,status,1',
            'email' => 'required|email|unique:users,email,NULL,id,status,1',
            'password' => 'required|same:confirm-password',
            'role' => 'required',
            'status' => 'required',
            // 'primary_role' => 'required|in:' . implode(',', PrimaryRolePlay::values()),
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $roleIds = array_map('intval', (array) $request->input('role'));
        $user->assignRole($roleIds);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pages.people.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $userRole = $user->roles->all();
        $warehouse = Warehouse::where('status', 1)->get();
        $primaryRolePlay = PrimaryRolePlay::values();
        return view('admin.pages.people.users.edit', compact('user', 'roles', 'userRole', 'warehouse', 'primaryRolePlay'));

        // if ($request->ajax()) {
        //     $id = $request->id;
        //     $user = User::findOrFail($id);
        //     $roles = Role::all();
        //     $view = view('admin.pages.people.users.updateform', compact('user','roles'))->render();
        //     return response()->json(['html' => $view]);
        // }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            //here phone & email is unique for status 1
            'email' => 'required|email|unique:users,email,' . $id . ',id,status,1',
            'phone' => 'required|unique:users,phone,' . $id . ',id,status,1',
            'password' => 'same:confirm-password',
            'role' => 'required',
            'status' => 'required',
            // 'primary_role' => 'required|in:' . implode(',', PrimaryRolePlay::values()),
        ]);

        $input = $request->all();

        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $user = User::findOrFail($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();

        $roleIds = array_map('intval', (array) $request->input('role'));
        $user->assignRole($roleIds);

        return redirect()->route('admin.users.index')
            ->with('info', 'User updated successfully');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->update(array('is_deleted' => '1'));
        return redirect()->route('admin.users.index')
            ->with('error', 'User deleted successfully');
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        User::findOrFail($request->user_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'User Status change successfully');
    }
}
