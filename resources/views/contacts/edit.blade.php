@extends('layouts.app')

@section('title', 'تعديل رسالة')

@section('content')
    <h2>تعديل الرسالة</h2>

    <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $contact->name) }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">الرسالة</label>
            <textarea name="message" class="form-control @error('message') is-invalid @enderror">{{ old('message', $contact->message) }}</textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">تحديث</button>
    </form>
@endsection