@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-3">

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-white p-3 shadow-sm rounded border-left border-primary">
                <div>
                    <h1 class="h4 m-0 text-dark font-weight-bold">Gestion des Agents</h1>
                    <small class="text-muted">Contrôlez les accès de votre équipe Transit-Eye</small>
                </div>
                <div class="text-right">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-user-plus mr-1"></i> Nouvel Agent
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 text-uppercase small font-weight-bold px-4">Agent</th>
                                    <th class="border-0 text-uppercase small font-weight-bold">Contact</th>
                                    <th class="border-0 text-uppercase small font-weight-bold">Agence Affectée</th>
                                    <th class="border-0 text-uppercase small font-weight-bold">Inscription</th>
                                    <th class="border-0 text-center text-uppercase small font-weight-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0d6efd&color=fff&bold=true" 
                                                     class="rounded-circle mr-3 shadow-sm" width="40" alt="Avatar">
                                                <div>
                                                    <div class="font-weight-bold text-dark">{{ $user->name }}</div>
                                                    <small class="text-muted text-uppercase" style="font-size: 0.7rem;">ID #{{ $user->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="text-dark small"><i class="fas fa-envelope mr-1 text-muted"></i> {{ $user->email }}</div>
                                            <div class="text-muted small"><i class="fas fa-phone mr-1"></i> {{ $user->phone ?? 'N/A' }}</div>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge badge-pill badge-light border px-3 py-2 text-primary">
                                                <i class="fas fa-building mr-1"></i> 
                                                {{ $user->agency->name ?? 'Non assignée' }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <span class="text-muted small">
                                                {{ $user->created_at?->translatedFormat('d M Y') ?? 'Date inconnue' }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.users.edit', $user->id) }}" 
                                                   class="btn btn-sm btn-outline-info mr-2 shadow-sm" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                                      onsubmit="return confirm('Attention : Cette action retirera définitivement l\'agent de votre équipe. Continuer ?');" 
                                                      style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-users-slash fa-2x mb-3 d-block"></i>
                                            Aucun agent trouvé dans le système.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection