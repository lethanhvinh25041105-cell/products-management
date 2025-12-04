@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container">
    <!-- Category Header -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <i class="fas fa-folder fa-3x text-primary mb-3"></i>
            <h2>{{ $category->name }}</h2>
            <p class="text-muted">
                <i class="fas fa-box"></i> {{ $category->products->count() }} sản phẩm
            </p>
        </div>
    </div>

    <!-- Products Grid -->
    <h3 class="text-white mb-4">
        <i class="fas fa-shopping-bag"></i> Sản Phẩm Trong Danh Mục
    </h3>

    <div class="row g-4">
        @forelse($category->products as $product)
        <div class="col-md-3">
            <div class="card h-100">
                <div class="position-relative">
                    <img src="{{ $product->images }}" class="card-img-top product-img" alt="{{ $product->name }}">
                    @if($product->sale_price)
                        <span class="badge badge-sale">
                            -{{ $product->discount_percent }}%
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    <h6 class="card-title">{{ Str::limit($product->name, 40) }}</h6>
                    <div class="mb-2">
                        @if($product->sale_price)
                            <div class="price-original">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </div>
                            <div class="price-sale">
                                {{ number_format($product->sale_price, 0, ',', '.') }} đ
                            </div>
                        @else
                            <div class="price-sale">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i> Danh mục này chưa có sản phẩm nào
            </div>
        </div>
        @endforelse
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Quay Lại Danh Mục
        </a>
    </div>
</div>
@endsection
