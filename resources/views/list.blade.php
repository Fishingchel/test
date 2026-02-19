@extends('layouts.template')

@section('title')
Список задач
@endsection


@section('content')


<div class="wrapper_main col-12">

    <h1>Список задач</h1><br>

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif



            @if(isset($task) && count($task) > 0)
                <div style="display: flex; flex-direction: column; width: 1000px;">                    
                    <div style="display: flex; justify-content: space-between; font-weight: bold; background-color: #ccc; padding:15px;">
                        <div>#</div>
                        <div style="width: 300px;">Задача</div>
                        <div>Статус</div>
                        <div>Редактировать / Удалить</div>
                    </div>
                    @foreach($task as $v)
                        <div style="display: flex; justify-content: space-between; padding:15px;">
                            <div>{{ $v->id}}</div>
                            <div style="width: 300px;"><a href="{{ route('show', ['id' => $v->id]) }}">{{ $v->title}}</a></div>
                            <div>{{ $v->status}}</div>

                            <div style="display: flex; margin-right: -15px;">
                                <div>
                                    <a href="{{ route('edit', ['id' => $v->id]) }}" class="button">Редактировать</a>
                                </div>
                                <div>

                                    <form action="{{ route('delete', $v->id) }}" method="POST" id="{{ $v->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <a href="#" onclick="document.getElementById('{{ $v->id }}').submit();" class="button red">Удалить</a>
                                        {{-- 
                                        <button type="submit" class="btn btn-danger">Удалить</button>
                                        --}}
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif


    <div style="margin-top: 20px;">
        <a href="{{ route('create') }}" class="button" style="">Создать задачу</a>
    </div>
</div>
@endsection
