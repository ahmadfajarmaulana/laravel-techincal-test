@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <div class="container mt-4 d-flex flex-column justify-content-center align-items-center">
        <h1>Admin Dashboard</h1>
        <br>
        <div id="welcome-msg"></div>
    </div>
@endsection

@push('scripts')
    <script>
        let token = localStorage.getItem('auth_token');
        if (!token) {
            alert('Please login first');
            window.location.href = '/login';
        } else {
            $.ajax({
                url: '/api/dashboard',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    console.log(res.data);
                    $('#welcome-msg').text(res.message);
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        alert('Unauthorized, please login');
                        window.location.href = '/login';
                    } else if (xhr.status === 403) {
                        alert('Access forbidden: Admin only');
                        window.location.href = '/login';
                    } else {
                        alert('Unexpected error');
                    }
                }
            });
        }
    </script>
@endpush
