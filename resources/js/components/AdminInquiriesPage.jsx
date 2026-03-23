import React from 'react';

export default function AdminInquiriesPage({ inquiries = [], respondBaseUrl = '', csrfToken = '' }) {
    return (
        <div>
            <h1 className="text-3xl font-bold mb-4">Inquiry Moderation</h1>
            <div className="space-y-3">
                {inquiries.map((inquiry) => (
                    <div key={inquiry.id} className="bg-white border border-slate-200 rounded-xl p-4">
                        <p className="font-semibold">From: {inquiry.user?.name} | Product: {inquiry.product?.name || 'General'}</p>
                        <p className="text-sm text-slate-600 my-2">{inquiry.message}</p>
                        <form method="POST" action={`${respondBaseUrl}/${inquiry.id}/respond`} className="flex gap-2">
                            <input type="hidden" name="_token" value={csrfToken} />
                            <input type="hidden" name="_method" value="PATCH" />
                            <input name="admin_response" defaultValue={inquiry.admin_response || ''} placeholder="Admin response" className="border border-slate-300 rounded-lg px-3 py-2 flex-1" required />
                            <button className="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Save</button>
                        </form>
                    </div>
                ))}
            </div>
        </div>
    );
}
