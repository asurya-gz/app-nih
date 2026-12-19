<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function list(Request $request)
    {
        $term = $request->string('search')->trim();
        $getRecord = User::where('nama', 'like', "%$term%")
            ->orWhere('email', 'like', "%$term%")
            ->orderBy('nama')->paginate(10)->withQueryString();

        return view('panel.user.list', compact('getRecord'));
    }

    public function add()
    {
        return $this->form(new User);
    }

    public function edit(int $id)
    {
        return $this->form(User::findOrFail($id));
    }

    private function form(User $account)
    {
        return view('panel.user.form', [
            'account' => $account,
            'groups' => Permission::getRecord(),
            'selected' => $account->exists ? $account->permissions->modelKeys() : [],
        ]);
    }

    public function insert(Request $request)
    {
        return $this->saveAccount($request, new User);
    }

    public function update(int $id, Request $request)
    {
        return $this->saveAccount($request, User::findOrFail($id));
    }

    public function delete(int $id)
    {
        return DB::transaction(function () use ($id) {
            $account = $this->lockAccount($id, false);
            $account->is_active = false;
            $account->save();
            $this->revokeSessions($account);
            Activity::record('account.deactivated', $id);

            return redirect('panel/user')->with('success', 'Akun dinonaktifkan.');
        });
    }

    private function saveAccount(Request $request, User $account)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($account)],
            'password' => [$account->exists ? 'nullable' : 'required', 'string', 'min:8', 'max:72'],
            'role' => ['required', Rule::in(['admin', 'karyawan'])],
            'is_active' => ['required', 'boolean'],
            'permission_id' => ['sometimes', 'array'],
            'permission_id.*' => ['integer', 'distinct', 'exists:permission,id'],
        ]);

        return DB::transaction(function () use ($data, $account) {
            $editing = $account->exists;
            if ($editing) {
                $account = $this->lockAccount($account->id, $data['role'] === 'admin' && $data['is_active']);
            }
            $account->fill(collect($data)->only(['nama', 'email', 'role'])->all());
            $account->is_active = $data['is_active'];
            if ($account->isDirty('email')) {
                $account->email_verified_at = null;
            }
            if (!empty($data['password'])) {
                $account->password = $data['password'];
            }
            $account->save();
            $changes = $account->permissions()->sync($account->role === 'admin' ? [] : ($data['permission_id'] ?? []));
            Activity::record($editing ? 'account.updated' : 'account.created', $account->id);
            if ($changes['attached'] || $changes['detached'] || $account->wasChanged('role')) {
                Activity::record('permissions.updated', $account->id);
            }
            if ($editing && (!$account->is_active || $account->wasChanged(['password', 'role']))) {
                $this->revokeSessions($account);
            }

            return redirect('panel/user')->with('success', 'Akun berhasil disimpan.');
        });
    }

    private function lockAccount(int $id, bool $remainsAdmin): User
    {
        $admins = User::where('role', 'admin')->where('is_active', true)->lockForUpdate()->get();
        $account = User::lockForUpdate()->findOrFail($id);
        if (!$remainsAdmin && $admins->count() === 1 && $admins->contains($account)) {
            throw ValidationException::withMessages(['role' => 'Minimal satu admin harus tetap aktif.']);
        }

        return $account;
    }

    private function revokeSessions(User $account): void
    {
        $account->forceFill(['remember_token' => null])->save();
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $account->id)->delete();
        }
        if (auth()->id() === $account->id) {
            auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
    }
}
