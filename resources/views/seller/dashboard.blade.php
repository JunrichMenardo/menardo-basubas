@extends('layouts.app')

@section('content')
<div
    id="seller-dashboard-react"
    data-props='@json([
        "productCount" => $productCount,
        "pendingOrders" => $pendingOrders,
    ])'
></div>
@endsection
