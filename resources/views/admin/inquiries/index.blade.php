@extends('layouts.app')

@section('content')
<div
    id="admin-inquiries-react"
    data-props='@json([
        "inquiries" => $inquiries->items(),
        "respondBaseUrl" => url("/admin/inquiries"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $inquiries->links() }}</div>
@endsection
