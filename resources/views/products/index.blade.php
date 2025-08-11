@extends('layout')

@section('title', 'Products')

@section('content')
    <h1 class="mb-4">Products</h1>

    <button class="btn btn-primary mb-3" id="btn-add">+ Add Product</button>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Description</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody id="product-table">
                <tr>
                    <td colspan="6" class="text-center">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <button id="prev-page" class="btn btn-secondary">Previous</button>
        <span id="page-info" class="font-weight-bold"></span>
        <button id="next-page" class="btn btn-secondary">Next</button>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="productModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form id="product-form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Product Form</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="product-id">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" id="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="description" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" id="price" class="form-control" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number" id="stock" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this product?
                    <input type="hidden" id="delete-id">
                </div>
                <div class="modal-footer">
                    <button id="confirm-delete" class="btn btn-danger">Yes, Delete</button>
                    <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '/login';
        }

        let currentPage = 1;
        function fetchProducts(page = 1) {
            $.ajax({
                url: '/api/products?page=' + page,
                headers: {
                    'Authorization': 'Bearer ' + token
                },
                success: function(res) {
                    if (!res.success) {
                        alert("Failed to fetch products");
                        return;
                    }

                    let response = res.data;
                    let rows = '';
                    let startNumber = (response.current_page - 1) * response.per_page + 1;

                    if (response.data.length === 0) {
                        rows = `<tr><td colspan="6" class="text-center">No products found</td></tr>`;
                    } else {
                        $.each(response.data, function(index, product) {
                            rows += `
                            <tr>
                                <td class="text-center">${startNumber + index}</td>
                                <td class="text-center">${product.name}</td>
                                <td class="text-center">${product.description ?? '-'}</td>
                                <td class="text-center">${product.price}</td>
                                <td class="text-center">${product.stock}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info btn-edit" data-id="${product.id}">Edit</button>
                                    <button class="btn btn-sm btn-danger btn-delete" data-id="${product.id}">Delete</button>
                                </td>
                            </tr>
                        `;
                        });
                    }

                    $('#product-table').html(rows);
                    $('#page-info').text(`Page ${response.current_page} of ${response.last_page}`);

                    $('#prev-page').prop('disabled', response.current_page === 1);
                    $('#next-page').prop('disabled', response.current_page === response.last_page);

                    currentPage = response.current_page;
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        alert('Unauthorized, please login');
                        window.location.href = '/login';
                    } else if (xhr.status === 403) {
                        alert('Access forbidden: Admin only');
                        window.location.href = '/login';
                    } else {
                        alert('Failed to fetch products');
                    }
                }
            })
        }

        $(document).ready(function() {
            fetchProducts();

            $('#prev-page').click(function() {
                if (currentPage > 1) fetchProducts(currentPage - 1);
            });

            $('#next-page').click(function() {
                fetchProducts(currentPage + 1);
            });

            $('#btn-add').click(function() {
                $('#product-form')[0].reset();
                $('#product-id').val('');
                $('#productModal').modal('show');
            });

            $(document).on('click', '.btn-edit', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: `/api/products/${id}`,
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    success: function(res) {
                        if (!res.success) {
                            alert("Failed to fetch product");
                            return;
                        }
                        let product = res.data;
                        $('#product-id').val(product.id);
                        $('#name').val(product.name);
                        $('#description').val(product.description);
                        $('#price').val(product.price);
                        $('#stock').val(product.stock);
                        $('#productModal').modal('show');
                    },
                    error: function(xhr) {
                        if (xhr.status === 401) {
                            alert('Unauthorized, please login');
                            window.location.href = '/login';
                        } else if (xhr.status === 403) {
                            alert('Access forbidden: Admin only');
                            window.location.href = '/login';
                        } else {
                            alert('Failed to fetch products');
                        }
                    }
                })
            });

            $('#product-form').submit(function(e) {
                e.preventDefault();
                let id = $('#product-id').val();
                let method = id ? 'PUT' : 'POST';
                let url = id ? `/api/products/${id}` : '/api/products';

                $.ajax({
                    url: url,
                    type: method,
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    data: {
                        name: $('#name').val(),
                        description: $('#description').val(),
                        price: $('#price').val(),
                        stock: $('#stock').val(),
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (!res.success) {
                            alert("Failed to save product");
                            return;
                        }
                        $('#productModal').modal('hide');
                        fetchProducts(currentPage);
                    },
                    error: function(xhr) {
                        if (xhr.status === 401) {
                            alert('Unauthorized, please login');
                            window.location.href = '/login';
                        } else if (xhr.status === 403) {
                            alert('Access forbidden: Admin only');
                            window.location.href = '/login';
                        } else {
                            alert('Failed to fetch products');
                        }
                    }
                });
            });

            $(document).on('click', '.btn-delete', function() {
                $('#delete-id').val($(this).data('id'));
                $('#deleteModal').modal('show');
            });

            $('#confirm-delete').click(function() {
                let id = $('#delete-id').val();
                $.ajax({
                    url: `/api/products/${id}`,
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (!res.success) {
                            alert("Failed to delete product");
                            return;
                        }
                        $('#deleteModal').modal('hide');
                        fetchProducts(currentPage);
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
        });
    </script>
@endpush
