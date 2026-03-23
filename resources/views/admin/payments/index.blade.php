@extends('layouts.app')

@section('content')
<div
    id="admin-payments-react"
    data-props='@json([
        "methods" => $methods,
        "storeUrl" => route("admin.payments.store"),
        "toggleBaseUrl" => url("/admin/payment-methods"),
        "csrfToken" => csrf_token(),
    ])'
></div>
@endsection
