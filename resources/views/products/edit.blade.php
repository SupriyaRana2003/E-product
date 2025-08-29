@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                
                <!-- Card Header -->
                <div class="card-header bg-warning text-dark text-center rounded-top-4">
                    <h3 class="mb-0">✏ Edit Product</h3>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4">
                    <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="{{ $product->name }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3" required>{{ $product->description }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Price</label>
                                <input type="number" name="price" class="form-control" 
                                       value="{{ $product->price }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Quantity</label>
                                <input type="number" name="quantity" class="form-control" 
                                       value="{{ $product->quantity }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Current Image</label><br>
                            @if($product->image)
                                <img src="{{ asset('uploads/products/'.$product->image) }}" 
                                     width="120" 
                                     class="rounded shadow-sm border mb-2">
                            @else
                                <p class="text-muted">No image uploaded</p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Change Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <!-- Card Footer (Buttons) -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">⬅ Back</a>
                            <button type="submit" class="btn btn-success">💾 Update Product</button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
