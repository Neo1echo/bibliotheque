@foreach (['succes' => 'success', 'avertissement' => 'warning', 'erreur' => 'danger'] as $cle => $classe)
    @if (session($cle))
        <div class="alert alert-{{ $classe }} alert-dismissible fade show" role="{{ $cle === 'erreur' ? 'alert' : 'status' }}">
            {{ session($cle) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
@endforeach
@if (session('mdp_provisoire'))
    <div class="alert alert-info border-info" role="alert">
        <h2 class="h6 mb-1"><i class="bi bi-key" aria-hidden="true"></i> Mot de passe provisoire</h2>
        <p class="mb-1">À remettre à la personne au guichet. Il ne sera plus jamais affiché (SEC-02) et devra être changé à la première connexion.</p>
        <code class="fs-4 user-select-all">{{ session('mdp_provisoire') }}</code>
    </div>
@endif
@if ($errors->any() && ! isset($sansResumeErreurs))
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif
