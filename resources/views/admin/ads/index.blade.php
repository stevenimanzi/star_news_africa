@extends('admin.layout')

@section('title', 'Manage Advertisements')

@section('content')
<div class="row g-4">
    <!-- Ad Requests -->
    <div class="col-12">
        <div class="admin-panel">
            <div class="admin-panel-header">
                <h5 class="fw-bold mb-0">Incoming Ad Requests</h5>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Client Info</th>
                            <th>Target Position</th>
                            <th>Duration / Budget</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adRequests as $req)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $req->company_name }}</div>
                                <div class="text-muted small">{{ $req->contact_email }}</div>
                            </td>
                            <td><span class="badge bg-secondary">{{ $req->ad_position }}</span></td>
                            <td>
                                {{ $req->duration_days }} days<br>
                                <span class="text-success fw-bold">${{ number_format($req->budget, 2) }}</span>
                            </td>
                            <td>
                                @if($req->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($req->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-primary text-white">Review</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No pending ad requests.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $adRequests->links() }}
            </div>
        </div>
    </div>
    
    <!-- Active Ads -->
    <div class="col-12 mt-4">
        <div class="admin-panel">
            <div class="admin-panel-header">
                <h5 class="fw-bold mb-0">Active & Configured Ads</h5>
                <div class="d-flex gap-2">
                    <form id="bulkDeleteForm" action="{{ route('admin.ads.bulk-destroy') }}" method="POST" class="d-none me-2" id="bulkActionBtn" onsubmit="return confirm('Are you sure you want to delete all selected ads?')">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                            <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                        </button>
                    </form>
                    <a href="{{ route('admin.ads.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus me-1"></i> Add Ad Manually</a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                            <th>Position</th>
                            <th>Image/Content</th>
                            <th>Link</th>
                            <th>Active Dates</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeAds as $ad)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $ad->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                            <td><span class="badge bg-primary">{{ $ad->position }}</span></td>
                            <td style="max-width: 250px;">
                                @if($ad->ad_type === 'image')
                                    <div class="border rounded p-1 bg-light d-flex align-items-center justify-content-center" style="height: 60px; overflow: hidden;">
                                        <img src="{{ str_starts_with($ad->image_path, 'http') ? $ad->image_path : asset('storage/' . $ad->image_path) }}" class="img-fluid" style="max-height: 100%; object-fit: contain;" alt="Ad">
                                    </div>
                                @else
                                    <span class="text-muted small">Code Snippet/Video</span>
                                @endif
                            </td>
                            <td style="max-width: 150px;">
                                <a href="{{ $ad->link_url }}" target="_blank" class="text-truncate d-block" title="{{ $ad->link_url }}">{{ $ad->link_url }}</a>
                            </td>
                            <td class="small">
                                <div><span class="text-muted">Start:</span> {{ $ad->start_date }}</div>
                                <div><span class="text-muted">End:</span> {{ $ad->end_date }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.ads.edit', $ad->id) }}" class="btn btn-sm btn-light border"><i class="fa fa-pen text-primary"></i></a>
                                    <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this ad?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                No active advertisements found.
                            </td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $activeAds->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
