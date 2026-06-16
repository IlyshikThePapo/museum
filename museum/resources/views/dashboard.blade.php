@extends('layouts.app')

@section('content')
<div class="container py-5 mt-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle fa-4x text-gold"></i>
                    <h5 class="mt-2">{{ Auth::user()->name }}</h5>
                    <p class="text-muted small">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-gold text-dark">
                    <h4 class="mb-0">Личный кабинет</h4>
                </div>
                <div class="card-body">
                    <p>Добро пожаловать, {{ Auth::user()->name }}!</p>
                    <p>Вы можете добавлять ветеранов в Бессмертный полк и оставлять комментарии к экспонатам.</p>
                    
                    <div class="mt-4">
                        <a href="{{ route('veteran.create') }}" class="btn btn-gold">
                            <i class="fas fa-plus-circle me-2"></i>Добавить ветерана
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Мои ветераны -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Мои ветераны</h5>
                    <a href="{{ route('my.veterans') }}" class="btn btn-sm btn-gold">
                        <i class="fas fa-users me-2"></i>Все мои ветераны
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $myVeterans = App\Models\Veteran::where('user_id', Auth::id())->orderBy('created_at', 'desc')->limit(5)->get();
                    @endphp
                    @forelse($myVeterans as $veteran)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>{{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }}</strong>
                                <span class="badge 
                                    @if($veteran->status == 'pending') bg-warning text-dark
                                    @elseif($veteran->status == 'approved') bg-success
                                    @else bg-danger
                                    @endif">
                                    @if($veteran->status == 'pending') На модерации
                                    @elseif($veteran->status == 'approved') Одобрено
                                    @else Отклонено
                                    @endif
                                </span>
                            </div>
                            <p class="small mt-1">{{ Str::limit($veteran->feat_description, 100) }}</p>
                            @if($veteran->status == 'pending')
                                <a href="{{ route('veteran.edit', $veteran->id) }}" class="btn btn-sm btn-warning mt-1">Редактировать</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">Вы ещё не добавляли ветеранов.</p>
                        <a href="{{ route('veteran.create') }}" class="btn btn-sm btn-outline-gold mt-2">Добавить ветерана</a>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection