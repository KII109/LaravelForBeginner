@extends('layouts.app')

@section('title', 'Product List')

@section('content')
    <h2>Product List</h2>

    <form action="{{ route('products.index')}}" method="GET">

        <input type="text" name="keyword" placeholder="Search for products.." value="{{ request('keyword') }}">

        <select name="category_id">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Search</button>
    </form>

    @if($products->isEmpty())
        <p>No products yet</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Create At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                    <tr>
                        <td>{{ $products->firstItem() + $index }}</td>
                        <td>
                            @if(empty($product->name))
                                No product yet.
                            @else
                                <a href="{{ route('products.show', $product->id) }}">
                                    {{ $product->name }}
                                </a>
                            @endif
                        </td>
                        <td>
                            @if(empty($product->category))
                                There are no categories yet
                            @else
                                {{ $product->category->name }}
                            @endif
                        </td>
                        <td>
                            @if(empty($product->price))
                                No prices yet.
                            @else
                                {{ number_format($product->price, 0, ',', '.') }}đ
                            @endif
                        </td>
                        <td>
                            @if($product->stock == 0)
                                <span style="color: red">Out of stock</span>
                            @elseif($product->stock < 0)
                                <span style="color: red">Need to imports goods</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td>{{ $product->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            {{ $products->links() }}
        </div>
    @endif
@endsection
