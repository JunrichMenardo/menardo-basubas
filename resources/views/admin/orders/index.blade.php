@extends('layouts.app')

@section('content')
<div
    id="admin-orders-react"
    data-props='@json([
        "orders" => $orders->items(),
        "updateBaseUrl" => url("/admin/orders"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
