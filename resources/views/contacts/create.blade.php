@extends('layouts.app')

@section('title', 'إضافة رسالة')

@section('content')
    <h2>إضافة رسالة</h2>

    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">الرسالة</label>
            <textarea name="message" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
    </form>
@endsection