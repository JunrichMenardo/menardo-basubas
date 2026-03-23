@extends('layouts.app')

@section('content')
<div
    id="seller-orders-react"
    data-props='@json([
        "orders" => $orders->items(),
        "updateBaseUrl" => url("/seller/orders"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
