@extends('layouts.admin')

@section('page_title', 'Boîte de Réception')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-envelope mr-2 text-primary"></i> Centre de Notifications
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('notifications.readAll') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-check-double"></i> Tout marquer comme lu
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <tbody>
                                @forelse($notifications as $notification)
                                <tr style="{{ $notification->unread() ? 'background-color: #f0f7ff;' : '' }}">
                                    <td class="pl-4" style="width: 40px;">
                                        @if($notification->unread())
                                            <i class="fas fa-circle text-primary fa-xs"></i>
                                        @else
                                            <i class="far fa-circle text-muted fa-xs"></i>
                                        @endif
                                    </td>
                                    <td class="mailbox-subject">
                                        <a href="{{ route('notifications.read', $notification->id) }}" class="text-dark">
                                            <span class="{{ $notification->unread() ? 'font-weight-bold' : '' }}">
                                                {{ $notification->data['message'] }}
                                            </span>
                                            <br>
                                            <small class="text-muted">Code Colis : {{ $notification->data['code'] }}</small>
                                        </a>
                                    </td>
                                    <td class="text-right pr-4 align-middle text-muted">
                                        <small><i class="far fa-clock mr-1"></i> {{ $notification->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="fas fa-bell-slash fa-2x mb-2"></i><br>
                                        Aucune notification pour le moment.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($notifications->hasPages())
                <div class="card-footer px-4">
                    {{ $notifications->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection