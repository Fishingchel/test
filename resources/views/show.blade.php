@extends('layouts.template')

@section('title')
Описание задачи
@endsection


@section('content')


<div class="wrapper_main col-12">

    <h1>Задача № {{ $task->id }}</h1><br>

    <div style="display: flex; flex-direction: column; width: 1000px;">                    
        <div>Название: {{ $task->title }}</div>
        <div>Описание: {{ $task->description }}</div>
        <div>Статус: {{ $task->status }}</div>
    </div>
            
    <div style="margin-top: 30px;">
        <a href="{{ route('edit', ['id' => $task->id]) }}" class="button">Редактировать задачу</a>
        <a href="{{ route('list') }}" class="button-backup">Вернуться на список задач</a> 
    </div>
</div>
@endsection
