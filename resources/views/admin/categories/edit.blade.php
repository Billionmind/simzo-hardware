@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Product Category')
@section('page-description', 'Update how this category appears across the catalog and marketing pages.')

@section('content')
    @include('admin.categories.partials.form', [
        'action' => route('admin.categories.update', $category),
        'method' => 'PUT',
        'submitLabel' => 'Save changes',
    ])
@endsection
