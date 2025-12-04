@extends('layouts.app')

@section('title', 'Danh Mục Sản Phẩm')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2 class="text-white">
                <i class="fas fa-list"></i> Danh Mục Sản Phẩm
            </h2>
            <p class="text-white-50">Khám phá sản phẩm theo danh mục</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($categories as $category)
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-folder fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title">{{ $category->name }}</h5>
                    <p class="text-muted mb-3">
                        <i class="fas fa-box"></i> {{ $category->products_count }} sản phẩm
                    </p>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-primary">
                        Xem Sản Phẩm <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Chưa có danh mục nào
            </div>
        </div>
        @endforelse
    </div>

    @if($categories->hasPages())
    <div class="row mt-4">
        <div class="col">
            {{ $categories->links() }}
        </div>
    </div>
    @endif
</div>
@endsection
