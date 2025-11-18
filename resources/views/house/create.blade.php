@extends('layouts.app') {{-- Use your main layout --}}

@section('title', 'Add New House')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Add New House for Rent</h3>

    {{-- Display validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('house.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="title" class="form-label">House Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="col-md-6">
                <label for="rent" class="form-label">Rent (৳)</label>
                <input type="number" name="rent" id="rent" class="form-control" value="{{ old('rent') }}" required>
            </div>

            <div class="col-md-6">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <input type="number" name="bedrooms" id="bedrooms" class="form-control" value="{{ old('bedrooms',1) }}" min="1" required>
            </div>

            <div class="col-md-6">
                <label for="bathrooms" class="form-label">Bathrooms</label>
                <input type="number" name="bathrooms" id="bathrooms" class="form-control" value="{{ old('bathrooms',1) }}" min="1" required>
            </div>

            <div class="col-md-6">
                <label for="area" class="form-label">Area / Locality</label>
                <input type="text" name="area" id="area" class="form-control" value="{{ old('area') }}">
            </div>

            <div class="col-md-6">
                <label for="city" class="form-label">City</label>
                <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
            </div>

            
            <div class="col-md-6">
                <label for="mobile" class="form-label">Mobile</label>
                <input type="number" name="mobile" id="mobile" class="form-control" value="{{ old('mobile') }}">
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="col-md-6">
                <label for="image_url" class="form-label">Featured Image</label>
                <input type="file" name="image_url" id="image_url" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label d-block">Furnished?</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_furnished" id="furnished_yes" value="1" {{ old('is_furnished') == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="furnished_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_furnished" id="furnished_no" value="0" {{ old('is_furnished',0) == 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="furnished_no">No</label>
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label d-block">Available?</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_available" id="available_yes" value="1" {{ old('is_available',1) == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="available_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="is_available" id="available_no" value="0" {{ old('is_available') == 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="available_no">No</label>
                </div>
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary">Add House</button>
                <a href="{{ route('house.rent') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
