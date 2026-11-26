@extends('layouts.admin')

@section('title', 'Clients')
@section('heading', 'Gestion des clients')
@section('subheading', $users->total().' client(s) enregistré(s)')

@section('content')
    <div class="card-modern">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label" for="search">Recherche</label>
                    <input type="search" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Nom, e-mail, téléphone…">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="status">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-dark flex-grow-1" type="submit"><i class="bi bi-search"></i></button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Réservations</th>
                        <th>Total dépensé</th>
                        <th>Inscription</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm">{{ $user->initials }}</span>
                                    <div>
                                        <div class="cell-title">{{ $user->name }}</div>
                                        <div class="text-muted small">#{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">{{ $user->email }}</div>
                                <div class="text-muted small">{{ $user->phone ?: '—' }}</div>
                            </td>
                            <td>{{ $user->bookings_count }}</td>
                            <td class="fw-semibold">{{ money($user->total_spent ?? 0) }}</td>
                            <td class="text-muted small text-nowrap">{{ french_date($user->created_at) }}</td>
                            <td>
                                <span class="badge-soft badge-soft-{{ $user->status->color() }}">{{ $user->status->label() }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-dark" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                        @csrf
                                        <button class="btn {{ $user->isActive() ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                type="submit" title="{{ $user->isActive() ? 'Désactiver' : 'Réactiver' }}"
                                                data-confirm="{{ $user->isActive() ? 'Désactiver ce compte client ?' : 'Réactiver ce compte client ?' }}">
                                            <i class="bi {{ $user->isActive() ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun client trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-body">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
