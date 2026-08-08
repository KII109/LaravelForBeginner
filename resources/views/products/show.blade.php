@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
    <h2>Chi tiết sản phẩm</h2>

    <p><strong>Tên sản phẩm:</strong>{{ $product->name }}</p>
    <p><strong>Danh mục</strong>{{ $product->category->name }}</p>
    <p><strong>Giá</strong>{{ number_format($product->price, 0, ',', '.') }}đ</p>
    <p>
        <strong>Tồn kho</strong>

        @if($product->stock == 0)
            <span style="color: red">Hết hàng</span>
        @else
            {{ $product->stock }}
        @endif
    </p>
    <p>
        <strong>Mô tả</strong>

        @if($product->description)
            {{ $product->description }}
        @else
            Chưa có mô tả
        @endif
    </p>
    <p><strong>Ngày tạo</strong>{{ $product->created_at->format('d/m/Y H:i:s') }}</p>

    <a href="{{ route('products.index') }}">Quay lại danh sách</a>
@endsection
