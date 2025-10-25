@extends('layouts.app')

@section('title', 'Cities List')
@section('content')

    <div class="container mt-4">
        <h2 class="mb-2 text-white">Список городов</h2>
        <a href="{{ route('cities.create') }}" class="btn btn-outline-info mb-3">Добавить город</a>
        @session('success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Успех!</strong> {{ $value }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession
        <table class="table table-bordered table-dark table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Название</th>
                    <th>Опции</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cities as $city)
                    <tr>
                        <td>{{ $city->id }}</td>
                        <td>{{ $city->name }}</td>
                        <td>
                            <a href="{{ route('cities.show', $city->id) }}" class="btn btn-outline-warning">Просмотр</a>
                            <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-outline-info">Редактирование</a>
                            {{-- <form action="{{ route('cities.destroy', $city->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-outline-danger"
                                    onclick="return confirm('Вы уверены, что хотите удалить город?')">
                                    Удалить
                                </button>
                            </form> --}}

                            <button type="button" class="btn btn-outline-danger delete-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteCityModal"
                                data-name="{{ $city->name }}"
                                data-route="{{ route('cities.destroy', $city->id)}}">
                                Удалить
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3" class="text-center">Городов не найдено!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $cities->links('vendor.pagination.bootstrap-5-dark') }}

    {{--Delete modal--}}
    <div class="modal fade" id="deleteCityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Удалить город?</h5>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="modal-body">
                    <p>Вы собираетесь удалить город:</p>
                    <p class="fw-bold fs-5" id="cityName"></p>
                    <p>Это действие нельзя отменить.</p>
                </div>
                <div class="modal-footer border-0">
                    <button
                        type="button"
                        class="btn btn-outline-light"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            Удалить город
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.delete-btn');
        const deleteForm = document.getElementById('deleteForm');
        const cityNameElem = document.getElementById('cityName');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const deleteUrl = this.dataset.route;
                const cityName = this.dataset.name;
                
                cityNameElem.textContent = cityName;
                deleteForm.action = deleteUrl;
            });
        });

    })
</script>
@endsection