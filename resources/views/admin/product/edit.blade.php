@extends('layouts.admin')
@section('title', $viewData['title'])
@section('content')

<div class="card border-0 shadow mb-4">
    <div class="card-header bg-light fw-bold text-secondary">
        ✏️ Edit Product
    </div>
    <div class="card-body bg-white">

        @if ($errors->any())
            <ul class="alert alert-danger list-unstyled">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('admin.product.update', ['id'=> $viewData['product']->getId()]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label class="col-lg-3 col-form-label fw-semibold text-secondary">Name:</label>
                        <div class="col-lg-9">
                            <input name="name" value="{{ $viewData['product']->getName() }}"
                                type="text" class="form-control border-secondary">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label class="col-lg-3 col-form-label fw-semibold text-secondary">Price:</label>
                        <div class="col-lg-9">
                            <input name="price" value="{{ $viewData['product']->getPrice() }}"
                                type="number" class="form-control border-secondary">
                        </div>
                    </div>
                </div>
            </div>

            <!-- IMAGE -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label class="col-lg-3 col-form-label fw-semibold text-secondary">Image:</label>
                        <div class="col-lg-9">
                            <input class="form-control border-secondary" type="file" name="image">
                            <div class="mt-2">
                                <img src="{{ asset('/storage/'.$viewData['product']->getImage()) }}"
                                    alt="product image" width="100" class="rounded shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">&nbsp;</div>
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Description</label>
                <textarea class="form-control border-secondary" name="description"
                    rows="3">{{ $viewData['product']->getDescription() }}</textarea>
            </div>

            <button type="submit" class="btn btn-dark px-4">
                💾 Save Changes
            </button>

        </form>
    </div>
</div>

@endsection
