@extends('layouts.app')

@section('content')
<div
    id="seller-products-react"
    data-props='@json([
        "products" => $products->items(),
        "createUrl" => route("seller.products.create"),
        "editBaseUrl" => url("/seller/products"),
        "deleteBaseUrl" => url("/seller/products"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
