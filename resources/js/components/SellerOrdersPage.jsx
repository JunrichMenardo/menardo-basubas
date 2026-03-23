import React from 'react';

const statuses = ['pending', 'processing', 'payment_received', 'shipped', 'delivered', 'cancelled'];

export default function SellerOrdersPage({ orders = [], updateBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Seller Orders</h1>
            <div className="space-y-3">
                {orders.map((order) => (
                    <div key={order.id} className="bg-white border border-slate-200 rounded-xl p-4">
                        <div className="flex justify-between items-center mb-2">
                            <p className="font-semibold">Order #{order.id} • {order.user?.name}</p>
                            <p className="text-sm text-slate-600">{String(order.status).replaceAll('_', ' ').toUpperCase()}</p>
                        </div>
                        <form method="POST" action={`${updateBaseUrl}/${order.id}/status`} className="flex gap-2">
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="PATCH" />
                            <select name="status" defaultValue={order.status} className="border border-slate-300 rounded-lg px-3 py-1">
                                {statuses.map((status) => (
                                    <option key={status} value={status}>{status.replaceAll('_', ' ').toUpperCase()}</option>
                                ))}
                            </select>
                            <button className="px-3 py-1 border border-slate-300 rounded-lg hover:bg-slate-50">Update</button>
                        </form>
                    </div>
                ))}
            </div>
        </div>
    );
}
