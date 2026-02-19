@extends('layouts.template')

@section('title')
Создание задачи
@endsection


@section('content')


<div class="wrapper_main col-12">

    <h1>Создать задачу</h1><br>
            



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


                                    <form method="post" action="{{ route('store') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label"><b>Название</b></label>
                                            <input type="text" class="form-control" name="title">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><b>Описание</b></label>
                                            <textarea rows="15" class="form-control" name="description"></textarea>
                                        </div>


                                        <br><br>
                                        <a href="#" onclick="document.querySelector('form').submit();" class="button">Сохранить</a>
                                        <a href="{{ route('list') }}" class="button-backup" style="margin-left: 20px;">Вернуться к списку задач</a>
                                    </form>
                                    
                                    

                                </div>










</div>
@endsection
