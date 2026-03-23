import React from 'react';

export default function AdminCartsPage({ carts = [], clearBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Cart Monitoring</h1>
            <div className="space-y-3">
                {carts.map((cart) => (
                    <div key={cart.id} className="bg-white border border-slate-200 rounded-xl p-4 flex justify-between items-center">
                        <div>
                            <p className="font-semibold">{cart.user?.name} - {cart.product?.name}</p>
                            <p className="text-sm text-slate-500">Qty: {cart.quantity} • Size: {cart.size || 'N/A'}</p>
                        </div>
                        <form method="POST" action={`${clearBaseUrl}/${cart.user_id}`}>
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="DELETE" />
                            <button className="px-3 py-1 border border-slate-300 rounded-lg hover:bg-slate-50">Clear User Cart</button>
                        </form>
                    </div>
                ))}
            </div>
        </div>
    );
}
