@extends('layouts.app')

@section('content')
<div class="container-fluid" style="background-color:#f8f9fa;min-height: 100vh; padding: 30px;">
<div class="container">
    <h2 class="mb-4 text-center text-primary">Products</h2>
    <a href="{{route('products.create')}}" class="btn btn-success mb-3">➕Add Product</a>

    @if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
    @endif

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
       <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Image</th>
            <th>Actions</th>    
        </tr> 
        </thead>

        <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->quantity }}</td>
            
            <td>
               @if($product->image)
               <img src="{{asset('uploads/products/'.$product->image)}}" width="80" class="rounded shadow">
               @else
               no image 
               @endif
            </td>    





             <td>
                <a href="{{ route('products.show',$product->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('products.edit',$product->id) }}" class="btn btn-primary btn-sm">Edit</a>
                <form action="{{ route('products.destroy',$product->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
      </tr>
    @endforeach
    </tbody>
    </table>
</div>
</div>
@endsection