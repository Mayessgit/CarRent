@extends('layouts.admin')

@section('title', 'Modifier '.$car->full_name)
@section('heading', 'Modifier '.$car->brand.' '.$car->model)
@section('subheading', 'Immatriculation ' . $car->registration_number)

@section('content')
    @include('admin.cars.partials.form', [
        'car' => $car,
        'categories' => $categories,
        'statuses' => $statuses,
        'transmissions' => $transmissions,
        'fuelTypes' => $fuelTypes,
    ])
@endsection
