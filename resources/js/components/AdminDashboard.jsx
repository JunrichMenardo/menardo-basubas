import React from 'react';

export default function AdminDashboard({ usersCount = 0, productsCount = 0, ordersCount = 0, pendingApprovals = 0 }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-2">Admin Dashboard</h1>
            <p className="text-slate-600 mb-6">Centralized control panel for users, listings, orders, carts, inquiries, and payments.</p>
            <div className="grid md:grid-cols-4 gap-4">
                <div className="bg-white border border-slate-200 rounded-xl p-5">Users: <strong>{usersCount}</strong></div>
                <div className="bg-white border border-slate-200 rounded-xl p-5">Products: <strong>{productsCount}</strong></div>
                <div className="bg-white border border-slate-200 rounded-xl p-5">Orders: <strong>{ordersCount}</strong></div>
                <div className="bg-white border border-slate-200 rounded-xl p-5">Pending Listings: <strong>{pendingApprovals}</strong></div>
            </div>
        </div>
    );
}
