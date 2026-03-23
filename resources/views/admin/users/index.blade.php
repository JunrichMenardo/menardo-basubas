@extends('layouts.app')

@section('content')
<div
    id="admin-users-react"
    data-props='@json([
        "users" => $users->items(),
        "updateBaseUrl" => url("/admin/users"),
        "deleteBaseUrl" => url("/admin/users"),
        "csrfToken" => csrf_token(),
    ])'
></div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
