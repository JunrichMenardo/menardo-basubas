import React from 'react';

export default function SellerProductsPage({ products = [], createUrl = '#', editBaseUrl = '', deleteBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <div className="flex justify-between items-center mb-4">
                <h1 className="text-3xl font-bold">My Products</h1>
                <a href={createUrl} className="px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Add Product</a>
            </div>
            <p className="text-sm text-slate-600 mb-4">New or updated products stay as <strong>Pending Approval</strong> until an admin approves them. Customers can only see approved products.</p>
            <div className="space-y-3">
                {products.map((product) => (
                    <div key={product.id} className="bg-white border border-slate-200 rounded-xl p-4 flex justify-between items-center">
                        <div className="flex items-center gap-4">
                            {product.image_url ? (
                                <img src={product.image_url} alt={product.name} className="h-16 w-16 rounded-lg object-cover border border-slate-200" />
                            ) : (
                                <div className="h-16 w-16 rounded-lg bg-slate-100 border border-slate-200 grid place-items-center text-xs text-slate-500">No image</div>
                            )}
                            <div>
                                <p className="font-semibold">{product.brand} {product.name}</p>
                                <p className="text-sm text-slate-500">Stock: {product.stock} • {product.is_approved ? 'Approved' : 'Pending Approval'}</p>
                            </div>
                        </div>
                        <div className="flex gap-2">
                            <a href={`${editBaseUrl}/${product.id}/edit`} className="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Edit</a>
                            <form method="POST" action={`${deleteBaseUrl}/${product.id}`}>
                                <input type="hidden" name="_token" value={csrfToken} />
                                <input type="hidden" name="_method" value="DELETE" />
                                <button className="px-3 py-1.5 border border-red-200 text-red-700 rounded-lg hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
