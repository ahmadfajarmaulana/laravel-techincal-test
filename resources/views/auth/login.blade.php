<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-light">

    <div class="container mt-4 d-flex justify-content-center">
        <div class="card p-4" style="width: 100%; max-width: 400px;">
            <h3 class="mb-4 text-center">Login</h3>
            <form id="login-form">
                <div class="form-group mb-3">
                    <input type="email" id="email" placeholder="Email" class="form-control" required />
                </div>
                <div class="form-group mb-3">
                    <input type="password" id="password" placeholder="Password" class="form-control" required />
                </div>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>

            <div id="error-msg" class="text-danger mt-3 text-center"></div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#login-form').submit(function(e) {
            e.preventDefault();
            $.post('/api/login', {
                email: $('#email').val(),
                password: $('#password').val()
            }).done(function(res) {
                console.log(res);
                localStorage.setItem('auth_token', res.access_token);
                window.location.href = '/dashboard';
            }).fail(function(xhr) {
                $('#error-msg').text(xhr.responseJSON.message || 'Login failed');
            });
        });
    </script>
</body>
</html>
