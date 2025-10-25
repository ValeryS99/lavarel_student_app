@extends('layouts.app')

@section('title', 'Add Student')
@section('content')
    <h3>Создать студента</h3>
@endsection
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-3">

        <a href="{{ route('students.index')}}" class="btn btn-outline-warning mt-2">Назад</a>

            <div class="card bg-dark text-white mt-4">
                <div class="card-body border border-light rounded">
                    <form action="{{ route('students.store')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Имя</label>
                            <input type="text" 
                                name="name" 
                                class="form-control bg-dark text-white 
                                @error('name') is-invalid @enderror"
                                value="{{old('name')}}">

                            @error('name')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" 
                                name="email" 
                                class="form-control bg-dark text-white 
                                @error('email') is-invalid @enderror"
                                value="{{old('email')}}">
                            
                            @error('email')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="text" 
                                name="phone" 
                                class="form-control bg-dark text-white 
                                @error('phone') is-invalid @enderror"
                                value="{{old('phone')}}">
                            
                            @error('phone')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Адрес</label>
                            <input type="text" 
                                name="address" 
                                class="form-control bg-dark text-white 
                                @error('address') is-invalid @enderror"
                                value="{{old('address')}}">

                            @error('address')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Город</label>
                            <select name="city_id"
                                class="form-control bg-dark text-white @error('city_id') is-invalid @enderror">
                                <option value="">Выбрать город</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-outline-success text-white">Сохранить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
