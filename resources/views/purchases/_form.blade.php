<div class="mb-3">
    <label for="name" class="form-label"> Название </label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror " value="{{old('name', $purchase->name)}}"
        maxlength="255" require>

    @error('name')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>
<div class="mb-3">
    <label for="title" class="form-label"> Описание </label>
    <input type="description" name="description" id="description" class="form-control @error('description') is invalid @enderror " value="{{old('description', $purchase->description)}}">
</div>
//У
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Статус</label>
        <select name="status" id="status" class="form-select @error('status') is invalid @enderror" require>
            @foreach($statuses as $value => $label)
                <option value="{{$value}}" @selected(old('status', $purchase->status ?: 'new') === $value)>
                    {{$label}}
                </option>
            @endforeach
        </select>

        @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>
 //У