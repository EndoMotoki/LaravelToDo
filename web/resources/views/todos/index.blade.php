<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>
<body>
<h2>Todoリスト</h2>

<a href="/todos/create">追加</a>

@foreach($todos as $value)
    <div>
    <p>{{$value->id}}.{{$value->title}}
        @if($value->is_done)
            (完了済)
        @else
            (未完了)
        @endif
    </p>

        @if($value->due_date)
            <p>完了予定日 : {{$value->due_date}}</p>
        @endif

        <a href="/todos/edit/{{$value->id}}">{{ __('編集') }}</a>
        <form method="POST" action="{{route('todos.delete',['id'=>$value->id])}}">
            @csrf
            <button type="submit">削除</button>
        </form>
    </div>

@endforeach



{{--@dump($todos)--}}
</body>
</html>
