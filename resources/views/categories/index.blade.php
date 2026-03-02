@extends('layouts.app')

@section('title', 'جميع الفئات')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📁 جميع الفئات</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            ➕ إضافة فئة جديدة
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            قائمة الفئات
        </div>
        <form method="GET" action="{{ route('categories.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" 
               placeholder="ابحث عن فئة..."
               value="{{ request('search') }}">
        <button class="btn btn-primary">بحث</button>
    </div>
</form>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
           <thead class="table-dark">
    <tr class="text-center">
        <th>
            <a class="text-white text-decoration-none"
               href="{{ route('categories.index', [
                    'sort' => 'name',
                    'direction' => request('sort') == 'name' && request('direction') == 'asc' ? 'desc' : 'asc',
                    'search' => request('search')
               ]) }}">
                الاسم
                @if(request('sort') == 'name')
                    {!! request('direction') == 'asc' ? '↑' : '↓' !!}
                @endif
            </a>
        </th>

        <th>
            <a class="text-white text-decoration-none"
               href="{{ route('categories.index', [
                    'sort' => 'created_at',
                    'direction' => request('sort') == 'created_at' && request('direction') == 'asc' ? 'desc' : 'asc',
                    'search' => request('search')
               ]) }}">
                التاريخ
                @if(request('sort') == 'created_at')
                    {!! request('direction') == 'asc' ? '↑' : '↓' !!}
                @endif
            </a>
        </th>

        <th>الوصف</th>
        <th width="180px">العمليات</th>
    </tr>
</thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr class="text-center align-middle">
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category->id) }}" 
                                   class="btn btn-warning btn-sm me-1">
                                    ✏️ تعديل
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('هل تريد الحذف؟')" 
                                            class="btn btn-danger btn-sm">
                                        🗑️ حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-4 text-muted">
                                لا توجد فئات حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links() }}
    </div>

</div>

@endsection