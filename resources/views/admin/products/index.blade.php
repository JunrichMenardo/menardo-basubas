@extends('layouts.app')

@section('content')
<div
    id="admin-products-react"
    data-props='@json([
        "products" => $products->items(),
        "approveBaseUrl" => url("/admin/products"),
        "toggleBaseUrl" => url("/admin/products"),
        "deleteBaseUrl" => url("/admin/products"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
