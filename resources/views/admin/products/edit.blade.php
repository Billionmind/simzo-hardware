@extends('layouts.admin')

@section('title', 'Edit Product')
@section('hide-admin-topbar', '1')
@section('page-title', 'Edit Product')
@section('page-description', 'Update product details, sales copy, featured flags, and pricing.')

@section('content')
    @include('admin.products.partials.form', [
        'action' => route('admin.products.update', $product),
        'method' => 'PUT',
        'submitLabel' => 'Save changes',
    ])
@endsection
