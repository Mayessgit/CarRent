@extends('layouts.admin')

@section('title', 'Nouveau véhicule')
@section('heading', 'Ajouter un véhicule')
@section('subheading', 'Renseignez les caractéristiques et les tarifs du nouveau véhicule')

@section('content')
    @include('admin.cars.partials.form', [
        'car' => $car,
        'categories' => $categories,
        'statuses' => $statuses,
        'transmissions' => $transmissions,
        'fuelTypes' => $fuelTypes,
    ])
@endsection
