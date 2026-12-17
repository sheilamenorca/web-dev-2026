@props(['status'])

@if($status && $status->name == 'Active')
    <span class="badge bg-success">Active</span>
@elseif($status)
    <span class="badge bg-secondary">{{ $status->name }}</span>
@else
    <span class="badge bg-secondary">No status</span>
@endif