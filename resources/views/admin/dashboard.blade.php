@extends('layouts.app')

@section('content')
<div
    id="admin-dashboard-react"
    data-props='@json([
        "usersCount" => $usersCount,
        "productsCount" => $productsCount,
        "ordersCount" => $ordersCount,
        "pendingApprovals" => $pendingApprovals,
    ])'
></div>
@endsection
