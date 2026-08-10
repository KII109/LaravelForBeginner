@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <h2>Product Details</h2>

    <p>
        <strong>Product: </strong>

        @if(empty($product->name))
            Chưa có tên sản phẩm
        @else
            {{ $product->name }}
        @endif
    </p>
    <p>
        <strong>Category: </strong>

        @if(empty($product->category))
            There are no categories yet
        @else
            {{ $product->category->name }}
        @endif
    </p>
    <p>
        <strong>Price: </strong>

        @if(empty($product->price))
            No prices yet.
        @else
            {{ number_format($product->price, 0, ',', '.') }}đ
        @endif
    </p>
    <p>
        <strong>Stock: </strong>

        @if($product->stock == 0)
            <span style="color: red">Out of stock</span>
        @elseif($product->stock < 0)
            <span style="color: red">Need to imports goods</span>
        @else
            {{ $product->stock }}
        @endif
    </p>
    <p>
        <strong>Description: </strong>

        @if(empty($product->description))
            No description available
        @else
            {{ $product->description }}
        @endif
    </p>
    <p><strong>Created At: </strong>{{ $product->created_at->format('d/m/Y H:i:s') }}</p>

    <a href="{{ route('products.index') }}">Return to list</a>
@endsection
