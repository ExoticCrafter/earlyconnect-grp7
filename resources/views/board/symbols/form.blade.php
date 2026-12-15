@extends('account._base')

@section('title', $symbol ? 'Edit symbol' : 'Add symbol')

@section('content')
<h1 class="h4 mb-3">{{ $symbol ? 'Edit symbol' : 'Add symbol' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST"
              action="{{ $symbol ? route('board.symbols.update', $symbol['symbolID']) : route('board.symbols.store') }}">
            @csrf
            @if ($symbol) @method('PUT') @endif

            <div class="mb-3">
                <label for="label" class="form-label">Label</label>
                <input type="text" id="label" name="label" maxlength="50"
                       value="{{ old('label', $symbol['label'] ?? '') }}"
                       class="form-control @error('label') is-invalid @enderror" placeholder="e.g. Water">
                @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                    <option value="">Choose a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $symbol['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="speechText" class="form-label">What it says <span class="text-muted">(optional, uses the label if empty)</span></label>
                <input type="text" id="speechText" name="speechText" maxlength="100"
                       value="{{ old('speechText', $symbol['speechText'] ?? '') }}"
                       class="form-control @error('speechText') is-invalid @enderror" placeholder="e.g. I want water">
                @error('speechText')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <span class="form-label d-block">Picture</span>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($emojis as $emoji)
                        <label class="border rounded-3 p-1 text-center" style="cursor:pointer; width:3.2rem;">
                            <input type="radio" name="emoji" value="{{ $emoji }}" class="form-check-input d-block mx-auto mb-1"
                                   @checked(old('emoji', $symbol['emoji'] ?? '') === $emoji)>
                            <span style="font-size:1.6rem;">{{ $emoji }}</span>
                        </label>
                    @endforeach
                </div>
                @error('emoji')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="form-text">Prototype: choose a picture. Uploading your own picture comes in the real build.</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $symbol ? 'Save changes' : 'Add symbol' }}</button>
                <a href="{{ route('board.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
