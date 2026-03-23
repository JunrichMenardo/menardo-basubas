@extends('layouts.app')

@section('content')
<div
    id="admin-carts-react"
    data-props='@json([
        "carts" => $carts->items(),
        "clearBaseUrl" => url("/admin/carts/user"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $carts->links() }}</div>
@endsection
