import React from 'react';

export default function AdminPaymentsPage({ methods = [], storeUrl = '', toggleBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Payment Methods</h1>
            <form method="POST" action={storeUrl} className="bg-white border border-slate-200 rounded-xl p-4 mb-4 grid md:grid-cols-3 gap-2">
                <input type="hidden" name="_token" value={csrfToken} />
                <input name="name" placeholder="Method Name" className="border border-slate-300 rounded-lg px-3 py-2" required />
                <input name="code" placeholder="Code (e.g. cod, stripe)" className="border border-slate-300 rounded-lg px-3 py-2" required />
                <button className="px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">Add Method</button>
            </form>

            <div className="space-y-2">
                {methods.map((method) => (
                    <div key={method.id} className="bg-white border border-slate-200 rounded-xl p-3 flex justify-between items-center">
                        <p>{method.name} ({method.code}) - {method.is_enabled ? 'Enabled' : 'Disabled'}</p>
                        <form method="POST" action={`${toggleBaseUrl}/${method.id}/toggle`}>
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="PATCH" />
                            <button className="px-3 py-1 border border-slate-300 rounded-lg hover:bg-slate-50">Toggle</button>
                        </form>
                    </div>
                ))}
            </div>
        </div>
    );
}
