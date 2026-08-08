@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
    <h2>Danh sách sản phẩm</h2>

    <form action="{{ route('products.index')}}" method="GET">

        <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm.." value="{{ request('keyword') }}">

        <select name="category_id">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Tìm kiếm</button>
    </form>

    @if($products->isEmpty())
        <p>Chưa có sản phẩm nào</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                    <tr>
                        <td>{{ $products->firstItem() + $index }}</td>
                        <td><a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a></td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ number_format($product->price, 0, ',', '.') }}đ</td>
                        <td>
                            @if($product->stock == 0)
                                <span style="color: red">Hết hàng</span>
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
