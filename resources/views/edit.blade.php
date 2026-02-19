@extends('layouts.template')

@section('title')
Создание задачи
@endsection


@section('content')


<div class="wrapper_main col-12">



    

            <h1>Редакитрование задачи №{{ $task->id }}</h1><br>

                                <div class="card-body">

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


                                    <form method="post" action="{{ route('update', ['id' => $task->id ]) }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label"><b>Название</b></label>
                                            <input type="text" class="form-control" name="title" value="{{ $task->title }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><b>Описание</b></label>
                                            <textarea rows="15" class="form-control" name="description">{{ $task->description }}</textarea>
                                        </div>

                                        @if (isset($status) && count($status) > 0)
                                        <div class="mb-3">
                                            <label class="form-label"><b>Статус</b></label>
  
                                            <select name="status" style="margin-right: 20px;">
                                                @foreach($status as $s)
                                                    <option value="{{ $s->id}}"  {{ $s->id == $task->status_id ? 'selected' : '' }}>{{ $s->status}}</option>
                                                @endforeach
                                            </select>
                                        </div>                                      
                                        @endif  


                                        <br><br>
                                        <a href="#" onclick="document.querySelector('form').submit();" class="button">Сохранить</a>
                                        <a href="{{ route('list') }}" class="button-backup" style="margin-left: 20px;">Вернуться к списку задач</a>
                                    </form>
                                    
                                </div>









</div>
@endsection
