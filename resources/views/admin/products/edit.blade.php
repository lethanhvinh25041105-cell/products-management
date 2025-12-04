@extends('layouts.app')

@section('title', 'Chỉnh Sửa Sản Phẩm')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Chỉnh Sửa Sản Phẩm #{{ $product->id }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Tên sản phẩm -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-box"></i> Tên Sản Phẩm <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Danh mục -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">
                                <i class="fas fa-list"></i> Danh Mục <span class="text-danger">*</span>
                            </label>
                            <select name="category_id"
                                    id="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Giá -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">
                                        <i class="fas fa-tag"></i> Giá Gốc <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           name="price"
                                           id="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           value="{{ old('price', $product->price) }}"
                                           step="0.01"
                                           min="0"
                                           required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sale_price" class="form-label">
                                        <i class="fas fa-percentage"></i> Giá Khuyến Mãi
                                    </label>
                                    <input type="number"
                                           name="sale_price"
                                           id="sale_price"
                                           class="form-control @error('sale_price') is-invalid @enderror"
                                           value="{{ old('sale_price', $product->sale_price) }}"
                                           step="0.01"
                                           min="0">
                                    @error('sale_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Hình ảnh -->
                        <div class="mb-3">
                            <label for="images" class="form-label">
                                <i class="fas fa-image"></i> Link Hình Ảnh
                            </label>
                            <input type="text"
                                   name="images"
                                   id="images"
                                   class="form-control @error('images') is-invalid @enderror"
                                   value="{{ old('images', $product->images) }}"
                                   placeholder="https://...">
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($product->images)
                                <div class="mt-2">
                                    <img src="{{ $product->images }}" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                                </div>
                            @endif
                        </div>

                        <!-- Trạng thái -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox"
                                       name="status"
                                       id="status"
                                       class="form-check-input"
                                       value="1"
                                       {{ old('status', $product->status) ? 'checked' : '' }}>
                                <label for="status" class="form-check-label">
                                    <i class="fas fa-eye"></i> Hiển thị sản phẩm
                                </label>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Cập Nhật
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
