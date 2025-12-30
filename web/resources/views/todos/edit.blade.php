<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>
<body>

@if(isset($todos))
    <h2>編集画面</h2>
@else
    <h2>作成画面</h2>
@endif

@if(isset($todos))
<form action="{{ route('todos.update', $todos->id) }}" method="post" class="form-example">
    @csrf
    <div class="form-example">
        <label for="title">タスク名: </label>
        <input type="text" name="title" id="title" value="{{$todos->title}}" required />
    </div>
    <div>
        <label for="due_date">完了予定日: </label>
        <input type="text" name="due_date" id="due_date" value="{{$todos->due_date}}" />
    </div>
    <br>
    <div class="form-example">
        <input type="submit" value="登録!" />
    </div>
</form>
@else
    <form action="{{ route('todos.add') }}" method="post" class="form-example">
        @csrf
        <div class="form-example">
            <label for="title">タスク名: </label>
            <input type="text" name="title" id="title" value="" required/>
        </div>
        <div>
            <label for="due_date">完了予定日: </label>
            <input type="text" name="due_date" id="due_date" value=""/>
        </div>
        <br>
        <div class="form-example">
            <input type="submit" value="登録!"/>
        </div>
    </form>
@endif




{{--@dump($todos)--}}
</body>
</html>
