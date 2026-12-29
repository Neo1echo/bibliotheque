@if(session('successMsg'))
    <div class="message" role="status"><span>{{ session('successMsg') }}</span></div>
@endif

@if(session('errorMsg'))
    <div class="message message-erreur" role="alert"><span>{{ session('errorMsg') }}</span></div>
@endif

@foreach($errors->all() as $message)
    <div class="message message-erreur" role="alert"><span>{{ $message }}</span></div>
@endforeach
