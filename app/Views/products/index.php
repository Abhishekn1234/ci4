
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Product List</h2>
        <a href="/ci4/public/index.php/product/create" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Product
        </a>
    </div>

    <div class="input-group mb-3">
    <span class="input-group-text bg-white">
        <i class="bi bi-search"></i>
    </span>
    <input type="text" id="search" class="form-control" placeholder="Search products...">
    <button class="btn btn-outline-secondary" id="resetSearch" type="button">
        <i class="bi bi-x-circle"></i> Reset
    </button>
</div>


    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Name</th>
                    <th>Attributes</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody id="productTable">
            <?php foreach($products as $p): 
                $attr = json_decode($p['attributes'], true);
            ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td>
                    <ul class="list-unstyled mb-0">
                        <li><strong>Brand:</strong> <?= $attr['brand'] ?></li>
                        <li><strong>RAM:</strong> <?= $attr['ram'] ?></li>
                        <li><strong>Storage:</strong> <?= $attr['storage'] ?></li>
                    </ul>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/ci4/public/index.php/product/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="/ci4/public/index.php/product/delete/<?= $p['id'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this product?')">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){

   
    function loadProducts(term = ''){
        $.ajax({
            url: '/ci4/public/index.php/product/search',
            type: 'GET',
            data: { term: term },
            success: function(data){
                $('#productTable').html(data);

                
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                  return new bootstrap.Tooltip(tooltipTriggerEl)
                });
            },
            error: function(){
                $('#productTable').html('<tr><td colspan="4" class="text-center text-danger">Error loading products</td></tr>');
            }
        });
    }

  
    loadProducts();


    $('#search').on('keyup', function(){
        var term = $(this).val();
        loadProducts(term);
    });

  
    $('#resetSearch').on('click', function(){
        $('#search').val('');
        loadProducts();
    });

});
</script>
</body>
</html>

