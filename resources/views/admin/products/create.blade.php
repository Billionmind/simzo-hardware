@extends('layouts.admin')

@section('title', 'Add Product')
@section('hide-admin-topbar', '1')
@section('page-title', 'Add Product')
@section('page-description', 'Create a new plumbing, electrical, or granite product and publish it with pricing and category placement.')

@section('content')
    @include('admin.products.partials.form', [
        'action' => route('admin.products.store'),
        'method' => 'POST',
        'submitLabel' => 'Create product',
    ])
@endsection
