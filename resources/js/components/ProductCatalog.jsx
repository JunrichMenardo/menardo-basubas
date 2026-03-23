import React from 'react';

export default function ProductCatalog({ products = [], brands = [], categories = [], filters = {} }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-1">Shoe Listings</h1>
            <p className="text-slate-600 mb-5">Find your next pair using dynamic filters and real-time stock.</p>

            <form method="GET" className="grid md:grid-cols-6 gap-2 mb-6 bg-white border border-slate-200 rounded-xl p-4">
                <input name="q" defaultValue={filters.q || ''} placeholder="Search by name, brand, or model" className="border border-slate-300 rounded-lg px-3 py-2 md:col-span-2" />
                <select name="brand" defaultValue={filters.brand || ''} className="border border-slate-300 rounded-lg px-3 py-2">
                    <option value="">All brands</option>
                    {brands.map((brand) => (
                        <option key={brand} value={brand}>{brand}</option>
                    ))}
                </select>
                <select name="category" defaultValue={filters.category || ''} className="border border-slate-300 rounded-lg px-3 py-2">
                    <option value="">All categories</option>
                    {categories.map((category) => (
                        <option key={category} value={category}>{category}</option>
                    ))}
                </select>
                <input name="min_price" defaultValue={filters.min_price || ''} placeholder="Min price" className="border border-slate-300 rounded-lg px-3 py-2" />
                <input name="max_price" defaultValue={filters.max_price || ''} placeholder="Max price" className="border border-slate-300 rounded-lg px-3 py-2" />
                <button className="md:col-span-6 px-3 py-2.5 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Apply Filters</button>
            </form>

            <div className="grid md:grid-cols-3 gap-4">
                {products.length > 0 ? products.map((product) => (
                    <article key={product.id} className="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm">
                        {product.image_url && (
                            <img src={product.image_url} alt={product.name} className="w-full h-44 object-cover rounded-lg mb-3 border border-slate-200" />
                        )}
                        <h2 className="font-semibold text-lg">{product.brand} {product.name}</h2>
                        <p className="text-sm text-slate-500">{product.category} • Stock: {product.stock}</p>
                        <p className="font-bold mt-2 text-slate-900">₱{Number(product.price).toFixed(2)}</p>
                        <div className="mt-3 flex gap-2">
                            <a href={`/customer/products/${product.id}`} className="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Details</a>
                            <form method="POST" action={`/customer/products/${product.id}/favorite`}>
                                <input type="hidden" name="_token" value={window.csrfToken || ''} />
                                <button className="px-3 py-1.5 border border-slate-300 rounded-lg hover:bg-slate-50">Favorite</button>
                            </form>
                        </div>
                    </article>
                )) : (
                    <p className="text-slate-600">No products found.</p>
                )}
            </div>
        </div>
    );
}
