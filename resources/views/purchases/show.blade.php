@extends('layouts.app')
@section('name', $purchases->name)//!
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-header d-flex justify-content-between align-items-center-gap-3">
            <h1 class="h4 mb-0">
                {{ $purchases->name }}
            </h1>
            <span class="badge-text-bg-{{ $purchases->status_bootstrap_class }}">
                {{ $purchases->status_label1 }}
            </span>
        </div>

        <div class="div card-body">
            <h2 class="h6 text-secondary">
                Категория товара
            </h2>
            @if($purchases->category)
            <p class="mb-4">
                {!! nl2br(e($purchase->category)) !!}
            </p>
            @else
            <p class="text-secondary mb-4">
                Категория отсутствует
            </p>
            @endif
        </div>
        
        <dl class="row mb-0">
            <dt class="col-sm-4">
                Индентификатор
            </dt>
            <dt class="col-sm-4">
                {{$purchase->id}}
            </dt>
            <dt class="col-sm-4">
                Дата изменение
            </dt>
            <dt class="col-sm-4">
                {{ $purchase->updated_at->format('d.m.Y') }}
            </dt>
        </dl>
    </div>
    <div class="card-footer d-flex flex-wrap gap-2">
        <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-sm btn-outline-warning">
            Редактировать
        </a>

        <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-primary">
            К списку
        </a>

        <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="ms-auto" onsubmit="return confirm('Удалить продукт?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                Удалить
            </button>
        </form>
    </div>
</div>
<!-- | name | string | Название товара |
| category | string | Категория товара |
| quantity | unsigned integer | Количество |
| status | string | Статус покупки |
| notes | text, nullable | Примечание |
| created_at | timestamp | Дата создания |
| updated_at | timestamp | Дата изменения | -->