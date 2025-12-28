<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();

        return view('todos.index', ['todos' => $todos]);
    }

    /**
     * タスクを新規登録
     * @return void
     */
    public function create()
    {
        Todo::create([
            'title' => 'test',
            'is_done' => 0,
        ]);
    }

    /**
     * タスク編集
     */
    public function edit($id)
    {
//        Todo::where('id',$request->id)
//            ->update(['title' => $request->title]);

        $todos = Todo::find($id);

        return view('todos.edit', ['todos' => $todos]);
    }

    /**
     * タスク更新
     */
    public function update(Request $request,$id)
    {
        $todos = Todo::find($id);

        $todos->title = $request->title;
        $todos->due_date = $request->due_date;

        $todos->save();

        return redirect('/todos');
    }

    public function delete($id)
    {
        $todos = Todo::find($id);
        $todos->delete();

        return redirect('/todos');
    }
}
