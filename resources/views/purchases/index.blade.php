@section('name', 'Продукты')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1">Продукты</h1>
        <p class="text-secondary mb-0">Всего найдено: {{ $purchases->total() }}</p>
        <a href="{{ route('purchases.create') }}" class="btn btn-primary">Добавить продукты</a>
    </div>

    <form action="{{ route('purchases.index') }}" class="row g-3" method="get">
        <div class="col-md-6">
            <label for="search" class="form-label">Поиск</label>
            <input type="text" name="search" id="search" class="form-control"
                   value="{{ old('search', $search ?? '') }}"
                   placeholder="Название">
        </div>

        <div class="col-md-4">
            <label for="status" class="form-label">Статус</label>
            <select name="status" id="status" class="form-select">
                <option value="">Все статусы</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $selectedStatus == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-primary w-100">Найти</button>
        </div>

        @if (!empty($search) || !empty($selectedStatus))
            <div class="col-12 mt-2">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">Сбросить фильтры</a>
            </div>
        @endif
    </form>
</div>

@if ($purchases->isEmpty())
    <div class="alert alert-info">Продукт по указанным условиям не найдены</div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>quantity</th>
                        <th>Статус</th>
                        <th>Примечание</th>
                        <th>Время создания</th>
                        <th>Дата изменения</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->id }}</td>
                            <td>
                                <a href="{{ route('purchases.show', $purchase) }}" class="fw-semibold text-decoration-none">
                                    {{ $purchase->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $purchase->status_bootstrap_class }}">
                                    {{ $purchase->status_label ?? $purchase->status }}
                                </span>
                            </td>

                            <td>{{ $purchase->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary">Открыть</a>
                                <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-sm btn-outline-warning">Изменить</a>
                                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить продукт?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
<!-- | name | string | Название товара |
| category | string | Категория товара |
| quantity | unsigned integer | Количество |
| status | string | Статус покупки |
| notes | text, nullable | Примечание |
| created_at | timestamp | Дата создания |
| updated_at | timestamp | Дата изменения | -->