@extends('layouts.app')

@section('content')
<div class="container py-5">
   <div class="row justify-content-center">
      <div class="col-md-8">
         
         <div class="card shadow-lg border-0 rounded-4 bg-dark text-light">
            
            <!-- Card Header -->
            <div class="card-header bg-primary text-white text-center rounded-top-4">
               <h3 class="mb-0">📦 Product Details</h3>
            </div>
            
            <!-- Card Body -->
            <div class="card-body p-4">
               
               <p><span class="fw-bold">Name:</span> {{ $product->name }}</p>
               <p><span class="fw-bold">Description:</span> {{ $product->description ?? 'No description' }}</p>
               <p><span class="fw-bold">Price:</span> ₹{{ number_format($product->price, 2) }}</p>
               <p><span class="fw-bold">Quantity:</span> {{ $product->quantity }}</p>
               
               @if($product->image)
                  <p class="fw-bold mb-1">Image:</p>
                  <img src="{{ asset('uploads/products/'.$product->image) }}" 
                       alt="Product Image" 
                       class="img-fluid rounded shadow-sm border" 
                       width="250">
               @else
                  <p><span class="fw-bold">Image:</span> No image uploaded</p>
               @endif
            </div>

            <!-- Card Footer -->
            <div class="card-footer text-center">
               <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">⬅ Back</a>
               <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">✏ Edit</a>
            </div>

         </div>
      </div>
   </div>
</div>
@endsection
