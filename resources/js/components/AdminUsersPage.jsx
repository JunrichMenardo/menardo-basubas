import React from 'react';

const roles = ['customer', 'seller', 'admin'];

export default function AdminUsersPage({ users = [], updateBaseUrl = '', deleteBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Manage Users</h1>
            <div className="space-y-3">
                {users.map((user) => (
                    <div key={user.id} className="bg-white border border-slate-200 rounded-xl p-4">
                        <div className="flex justify-between items-center">
                            <div>
                                <p className="font-semibold">{user.name} ({user.email})</p>
                                <p className="text-sm text-slate-500">Role: {user.role} • {user.is_active ? 'Active' : 'Inactive'}</p>
                            </div>
                            <form method="POST" action={`${deleteBaseUrl}/${user.id}`}>
                                <input type="hidden" name="_token" value={csrfToken} />
                                <input type="hidden" name="_method" value="DELETE" />
                                <button className="px-3 py-1.5 border border-red-200 text-red-700 rounded-lg hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                        <form method="POST" action={`${updateBaseUrl}/${user.id}`} className="mt-2 flex gap-2">
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="PATCH" />
                            <select name="role" defaultValue={user.role} className="border border-slate-300 rounded-lg px-3 py-1">
                                {roles.map((role) => <option key={role} value={role}>{role.charAt(0).toUpperCase() + role.slice(1)}</option>)}
                            </select>
                            <select name="is_active" defaultValue={user.is_active ? '1' : '0'} className="border border-slate-300 rounded-lg px-3 py-1">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <button className="px-3 py-1 border border-slate-300 rounded-lg hover:bg-slate-50">Save</button>
                        </form>
                    </div>
                ))}
            </div>
        </div>
    );
}
