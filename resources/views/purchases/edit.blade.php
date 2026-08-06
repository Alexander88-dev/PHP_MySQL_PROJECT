@extends('layouts.app')
@section('purchases', 'Новая продукт')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h4 mb-0">
            Редактирование продукт
        </h1>
    </div>
    <div class="card-body">
        <form action="{{route ('purchase.update', $purchase) }}" method="post">
            @csrf
            @method('PUT')
            @include('purchases._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" >
                    Создать продукт
                </button>

                <a href="{{ route('purchases.show', $purchase)}}" class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>

        </form>
    </div>
</div>
@endsection