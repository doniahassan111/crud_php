<?php include(VIEWS.'inc'.DS.'header.php'); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="h4 mb-0 fw-bold">Add New Product</h2>
                </div>
                
                <div class="card-body p-4">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php url('products/store'); ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small">Product Name</label>
                            <input type="text" required name="name" class="form-control form-control-sm p-2" id="name" placeholder="Enter product name">
                        </div>
                        
                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold small">Price</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">$</span>
                                <input type="text" required class="form-control p-2" name="price" id="price" placeholder="0.00">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold small">Description</label>
                            <textarea class="form-control form-control-sm p-2" required name="description" id="description" rows="2" placeholder="Enter product description"></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="qty" class="form-label fw-semibold small">Quantity</label>
                            <input type="number" required class="form-control form-control-sm p-2" name="qty" id="qty" placeholder="0" min="0">
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-sm p-2 fw-bold">
                                <i class="bi bi-plus-circle me-1"></i> Add Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include(VIEWS.'inc'.DS.'footer.php'); ?>

<style>
    body {
        background-color: #f8f9fa;
        padding-bottom: 20px;
    }
    
    .container {
        max-width: 100%;
        padding: 0 15px;
    }
    
    .card {
        border-radius: 0.8rem;
        overflow: hidden;
        margin-top: 1rem;
    }
    
    .card-header {
        border-radius: 0 !important;
    }
    
    .form-control, .form-control-sm {
        border-radius: 0.4rem;
        transition: all 0.3s;
        border: 1px solid #dee2e6;
        font-size: 0.9rem;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        border-color: #86b7fe;
    }
    
    .input-group-text {
        border-radius: 0.4rem 0 0 0.4rem;
        font-size: 0.9rem;
        padding: 0.375rem 0.5rem;
    }
    
    .btn {
        border-radius: 0.4rem;
        transition: all 0.3s;
        font-size: 0.9rem;
    }
    
    .alert {
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    
    .h4 {
        font-size: 1.25rem;
    }
    
    .small {
        font-size: 0.85rem;
    }
</style>