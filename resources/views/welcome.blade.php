@extends('layouts.app')

@section('title', 'Admin Panels')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="text-white mb-4">Добро пожаловать на администраторскую панель</h1>
    <p class="text-secondary fs-5 mb-5">Выберите панель для управления данными:</p>

    <div class="d-flex justify-content-center gap-4">
        <a href="{{ route('students.index') }}" class="btn btn-outline-info btn-lg px-5">
            Панель со студентами
        </a>
        <a href="{{ route('cities.index') }}" class="btn btn-outline-warning btn-lg px-5">
            Панель с городами
        </a>
    </div>
</div>
@endsection