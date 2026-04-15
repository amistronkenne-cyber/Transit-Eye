@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Boîte de réception (Notifications)</h3>
                    <div class="card-tools">
                        <a href="{{ route('notifications.readAll') }}" class="btn btn-sm btn-default">
                            Tout marquer comme lu
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mailbox-messages">
                        <table class="table table-hover table-striped">
                            <tbody>
                                @forelse(auth()->user()->notifications as $notification)
                                <tr class="{{ $notification->unread() ? 'fw-bold' : 'text-muted' }}" 
                                    style="{{ $notification->unread() ? 'background: #f4f6f9;' : '' }}">
                                    <td class="mailbox-name">
                                        <i class="fas fa-circle {{ $notification->unread() ? 'text-primary' : 'text-secondary' }} fa-xs"></i>
                                    </td>
                                    <td class="mailbox-subject">
                                        <a href="{{ route('notifications.read', $notification->id) }}" class="text-dark">
                                            {{ $notification->data['message'] }}
                                        </a>
                                    </td>
                                    <td class="mailbox-date text-right">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">Aucun message pour le moment.</td>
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