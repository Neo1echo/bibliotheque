@if(session('successMsg'))
    <div class="alert alert-success">{{ session('successMsg') }}</div>
@endif

@if(session('errorMsg'))
    <div class="alert alert-danger">{{ session('errorMsg') }}</div>
@endif

@foreach($errors->all() as $message)
    <div class="alert alert-danger">{{ $message }}</div>
@endforeach