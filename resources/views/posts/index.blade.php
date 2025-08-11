@extends('layout')

@section('title', 'User & Post')

@section('content')
    <ul class="nav nav-tabs" id="crudTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="users-tab" data-toggle="tab" href="#users" role="tab">Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="posts-tab" data-toggle="tab" href="#posts" role="tab">Posts</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="users" role="tabpanel">
            <h1 class="mb-4">Users</h1>
            <button class="btn btn-primary mb-3" id="btn-add-user">+ Add User</button>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="user-table">
                    <tr>
                        <td colspan="4" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-between align-items-center">
                <button class="btn btn-secondary" id="prev-user-page" disabled>Prev</button>
                <span id="user-page-info"></span>
                <button class="btn btn-secondary" id="next-user-page" disabled>Next</button>
            </div>
        </div>

        <div class="tab-pane fade" id="posts" role="tabpanel">
            <h1 class="mb-4">Posts</h1>
            <button class="btn btn-primary mb-3" id="btn-add-post">+ Add Post</button>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="post-table">
                    <tr>
                        <td colspan="5" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-between align-items-center">
                <button class="btn btn-secondary" id="prev-post-page" disabled>Prev</button>
                <span id="post-page-info"></span>
                <button class="btn btn-secondary" id="next-post-page" disabled>Next</button>
            </div>
        </div>

    </div>

    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="user-form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>User Form</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="user-id">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" id="user-name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="user-email" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="postModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="post-form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Post Form</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="post-id">
                        <div class="form-group">
                            <label>User</label>
                            <select id="post-user_id" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" id="post-title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Content</label>
                            <textarea id="post-content" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        let token = localStorage.getItem('auth_token');
        let csrfToken = $('meta[name="csrf-token"]').attr('content');

        if (!token) {
            window.location.href = '/login';
        }

        let userCurrentPage = 1;

        function fetchUsers(page = 1) {
            $.ajax({
                url: '/api/users',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch users");
                        return;
                    }
                    let response = res.data;
                    let rows = '';
                    let startNumber = (response.current_page - 1) * response.per_page + 1;

                    if (response.data.length === 0) {
                        rows = `<tr><td colspan="4" class="text-center">No users found</td></tr>`;
                    } else {
                        $.each(response.data, function(index, user) {
                            rows += `
                        <tr>
                            <td>${startNumber + index}</td>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info edit-user" data-id="${user.id}">Edit</button>
                                <button class="btn btn-sm btn-danger delete-user" data-id="${user.id}">Delete</button>
                            </td>
                        </tr>`;
                        });
                    }

                    $('#user-table').html(rows);
                    $('#user-page-info').text(`Page ${response.current_page} of ${response.last_page}`);
                    $('#prev-user-page').prop('disabled', response.current_page === 1);
                    $('#next-user-page').prop('disabled', response.current_page === response.last_page);
                    userCurrentPage = response.current_page;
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
            })
        }

        $(document).on('click', '#btn-add-user', function() {
            $('#user-form')[0].reset();
            $('#user-id').val('');
            $('#userModal').modal('show');
        });

        $(document).on('click', '.edit-user', function() {
            let id = $(this).data('id');
            $.ajax({
                url: `/api/users/${id}`,
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch user");
                        return;
                    }
                    let user = res.data;
                    $('#user-id').val(user.id);
                    $('#user-name').val(user.name);
                    $('#user-email').val(user.email);
                    $('#userModal').modal('show');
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
            })
        });

        $('#user-form').submit(function(e) {
            e.preventDefault();
            let id = $('#user-id').val();
            let method = id ? 'PUT' : 'POST';
            let url = id ? `/api/users/${id}` : '/api/users';
            $.ajax({
                url: url,
                type: method,
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                data: {
                    name: $('#user-name').val(),
                    email: $('#user-email').val(),
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to save user");
                        return;
                    }
                    $('#userModal').modal('hide');
                    fetchUsers(userCurrentPage);
                    fetchUsersForPostSelect();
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
        });

        $(document).on('click', '.delete-user', function() {
            if (!confirm("Delete user?")) return;
            let id = $(this).data('id');
            $.ajax({
                url: `/api/users/${id}`,
                type: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                data: {
                    _token: csrfToken
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to delete user");
                        return;
                    }
                    fetchUsers(userCurrentPage);
                    fetchUsersForPostSelect();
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
        });

        $('#prev-user-page').click(function() {
            if (userCurrentPage > 1) fetchUsers(userCurrentPage - 1);
        });

        $('#next-user-page').click(function() {
            fetchUsers(userCurrentPage + 1);
        });



        let postCurrentPage = 1;

        function fetchUsersForPostSelect() {
            $.ajax({
                url: '/api/users/all',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch users for posts");
                        return;
                    }
                    let opts = res.data.map(u => `<option value="${u.id}">${u.name}</option>`);
                    $('#post-user_id').html(opts);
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
            })
        }

        function fetchPosts(page = 1) {
            $.ajax({
                url: '/api/posts',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch posts");
                        return;
                    }
                    let response = res.data;
                    let rows = '';
                    let startNumber = (response.current_page - 1) * response.per_page + 1;

                    if (response.data.length === 0) {
                        rows = `<tr><td colspan="5" class="text-center">No posts found</td></tr>`;
                    } else {
                        $.each(response.data, function(index, post) {
                            rows += `
                        <tr>
                            <td class="text-center">${startNumber + index}</td>
                            <td class="text-center">${post.user ? post.user.name : '-'}</td>
                            <td class="text-center">${post.title}</td>
                            <td class="text-center">${post.content ?? '-'}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info edit-post" data-id="${post.id}">Edit</button>
                                <button class="btn btn-sm btn-danger delete-post" data-id="${post.id}">Delete</button>
                            </td>
                        </tr>`;
                        });
                    }

                    $('#post-table').html(rows);
                    $('#page-info').html(`Page ${response.current_page} of ${response.last_page}`);
                    postCurrentPage = response.current_page;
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
            })
        }

        $(document).on('click', '#btn-add-post', function() {
            $('#post-form')[0].reset();
            $('#post-id').val('');
            fetchUsersForPostSelect();
            $('#postModal').modal('show');
        });

        $(document).on('click', '.edit-post', function() {
            let id = $(this).data('id');

            $.ajax({
                url: `/api/posts/${id}`,
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch post");
                        return;
                    }
                    let post = res.data;
                    $('#post-id').val(post.id);
                    $('#post-user_id').val(post.user_id);
                    $('#post-title').val(post.title);
                    $('#post-content').val(post.content);
                    $('#postModal').modal('show');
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
            })
        });

        $('#post-form').submit(function(e) {
            e.preventDefault();
            let id = $('#post-id').val();
            let method = id ? 'PUT' : 'POST';
            let url = id ? `/api/posts/${id}` : '/api/posts';
            $.ajax({
                url: url,
                type: method,
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                data: {
                    user_id: $('#post-user_id').val(),
                    title: $('#post-title').val(),
                    content: $('#post-content').val(),
                    _token: csrfToken
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to save post");
                        return;
                    }
                    $('#postModal').modal('hide');
                    fetchPosts(postCurrentPage);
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
        });

        $(document).on('click', '.delete-post', function() {
            if (!confirm("Delete post?")) return;
            let id = $(this).data('id');
            $.ajax({
                url: `/api/posts/${id}`,
                type: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                data: {
                    _token: csrfToken
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to delete post");
                        return;
                    }
                    fetchPosts(postCurrentPage);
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
        });

        $('#prev-post-page').click(function() {
            if (postCurrentPage > 1) fetchPosts(postCurrentPage - 1);
        });

        $('#next-post-page').click(function() {
            fetchPosts(postCurrentPage + 1);
        });

        $(document).ready(function() {
            fetchUsers();
            fetchPosts();
        });
    </script>
@endpush
