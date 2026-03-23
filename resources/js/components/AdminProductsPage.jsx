import React from 'react';

export default function AdminProductsPage({ products = [], approveBaseUrl = '', toggleBaseUrl = '', deleteBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Manage Products</h1>
            <div className="space-y-3">
                {products.map((product) => (
                    <div key={product.id} className="bg-white border border-slate-200 rounded-xl p-4">
                        <div className="flex justify-between items-center">
                            <div className="flex items-center gap-4">
                                {product.image_url ? (
                                    <img src={product.image_url} alt={product.name} className="h-16 w-16 rounded-lg object-cover border border-slate-200" />
                                ) : (
                                    <div className="h-16 w-16 rounded-lg bg-slate-100 border border-slate-200 grid place-items-center text-xs text-slate-500">No image</div>
                                )}
                                <div>
                                    <p className="font-semibold">{product.brand} {product.name}</p>
                                    <p className="text-sm text-slate-500">Seller: {product.seller?.name ?? 'N/A'} • {product.is_approved ? 'Approved' : 'Pending'} • {product.is_active ? 'Active' : 'Disabled'}</p>
                                </div>
                            </div>
                            <div className="flex gap-2">
                                {!product.is_approved && (
                                    <form method="POST" action={`${approveBaseUrl}/${product.id}/approve`}>
                                        <input type="hidden" name="_token" value={csrfToken} />
                                        <input type="hidden" name="_method" value="PATCH" />
                                        <button className="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Approve</button>
                                    </form>
                                )}
                                <form method="POST" action={`${toggleBaseUrl}/${product.id}/toggle`}>
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <input type="hidden" name="_method" value="PATCH" />
                                    <button className="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Toggle</button>
                                </form>
                                <form method="POST" action={`${deleteBaseUrl}/${product.id}`}>
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <input type="hidden" name="_method" value="DELETE" />
                                    <button className="px-3 py-1.5 border border-red-200 text-red-700 rounded-lg hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
