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
     */
    public function create()
    {
        return view('todos.edit');
    }

    /**
     * タスク編集
     */
    public function edit($id)
    {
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

    /**
     * タスク削除
     * @param $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function delete($id)
    {
        $todos = Todo::find($id);
        $todos->delete();

        return redirect('/todos');
    }

    /**
     * タスク追加
     */
    public function add(Request $request)
    {
        $todos = new Todo();
        $todos->title = $request->title;
        $todos->due_date = $request->due_date;

        $todos->save();

        return redirect('/todos');

    }
}
