import React from 'react';

export default function SellerDashboard({ productCount = 0, pendingOrders = 0 }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-2">Seller Dashboard</h1>
            <p className="text-slate-600 mb-6">Manage listings, monitor stock, and update customer order status.</p>
            <div className="grid md:grid-cols-2 gap-4">
                <div className="bg-white border border-slate-200 rounded-xl p-5">Total Listings: <strong>{productCount}</strong></div>
                <div className="bg-white border border-slate-200 rounded-xl p-5">Pending Orders: <strong>{pendingOrders}</strong></div>
            </div>
        </div>
    );
}
