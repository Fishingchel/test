<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Status;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use App\Http\Requests\TaskUpdateRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = Task::leftjoin('statuses', 'tasks.status_id','=','statuses.id')
        ->select('tasks.*', 'statuses.status as status')
        ->orderBy('tasks.id','desc')
        ->paginate(20);        
        return view('list', ['task' => $task]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {

        $task = new Task();

        $task->title = $request->input('title');
        $task->description = $request->input('description');

        $status = Status::where('status', '=', 'Новая')->first();
        $task->status_id = $status['id'];

        $task->save();
        
        return redirect()->route('show', $task->id);
    }

    /**
     * Display the specified resource.
     */
    //public function show(Task $task)
    public function show(int $id)
    {
        $task = Task::leftjoin('statuses', 'tasks.status_id','=','statuses.id')
        ->select('tasks.*', 'statuses.status as status')
        ->where('tasks.id', '=', $id)
        ->orderBy('tasks.id','desc')
        ->first();        

        if (isset($task)) {
            return view('show', ['task' => $task]);
        } else {
            return back()->withErrors(['id' => 'Нет такой задачи']);
        }

        
    }

    /**
     * Show the form for editing the specified resource.
     */
    //public function edit(Task $task)
    public function edit(int $id)
    {
        $task = Task::leftjoin('statuses', 'tasks.status_id','=','statuses.id')
        ->select('tasks.*', 'statuses.status as status')
        ->where('tasks.id', '=', $id)
        ->orderBy('tasks.id','desc')
        ->first();       

        if (isset($task)) {
            $status = Status::all();
            return view('edit', ['task' => $task, 'status' => $status]);
        } else {
            return back()->withErrors(['id' => 'Нет такой задачи']);
        }
        

    }

    /**
     * Update the specified resource in storage.
     */
    //public function update(Request $request, Task $task)
    public function update(TaskUpdateRequest $request, int $id)
    {
        $task = Task::find($id);

        if (isset($task)){
            $task->title = $request->input('title');
            $task->description = $request->input('description');
            $task->status_id = $request->input('status');

            $task->save();
            
            //return view('show', $task->id)->with(['status' => 'Данные обновлены']);
            return redirect()->route('show', $task->id);
        } else {
            return back()->withErrors(['id' => 'Задача НЕ изменена']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    //public function delete(Task $task)
    public function delete(int $id)
    {
        $task = Task::find($id);

        if (isset($task)) {
            $task->delete();
            return redirect()->route('list')->with(['status'=>'Задача удалена']);   
        } else {
            return back()->withErrors(['id' => 'Задача НЕ удалена']);
        }
    }
}