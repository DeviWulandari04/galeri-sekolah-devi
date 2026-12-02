@extends('layouts.public')

@section('title', 'Peta Sekolah | Galeri Sekolah')

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endsection

@section('content')
    @include('components.school-map', ['location' => $location])
@endsection
