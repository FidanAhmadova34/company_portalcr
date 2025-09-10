@extends('layouts.app')

@section('content')
<h1>Yeni sənəd yüklə</h1>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="title" placeholder="Sənəd adı" required>
    <input type="file" name="file" required>
    <button type="submit">Yüklə</button>
</form>
@endsection
