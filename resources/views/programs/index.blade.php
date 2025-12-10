@extends('layouts.dashboard', ['title' => 'Programs'])

@section('content')
<h3 class="fw-bold mb-4">Program List</h3>

<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProgramModal">
        <i class="bi bi-plus-lg me-2"></i> Add Program
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light text-uppercase small">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Confirmation</th>
                    <th class="text-center" width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $program)
                <tr>
                    <td>{{ $program->title }}</td>
                    <td>{{ $program->category?->name ?? '-' }}</td>
                    <td>{{ $program->due_date?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <span class="badge 
                            @if($program->status == 'pending') bg-secondary
                            @elseif($program->status == 'process') bg-warning text-dark
                            @elseif($program->status == 'finished') bg-success
                            @endif">
                            {{ strtoupper($program->status) }}
                        </span>
                    </td>
                    <td>
                        @if($program->status == 'pending')
                            <form action="{{ route('program.status', $program->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="process">
                                <button class="btn btn-sm btn-warning">Process</button>
                            </form>
                        @elseif($program->status == 'process')
                            <form action="{{ route('program.status', $program->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="finished">
                                <button class="btn btn-sm btn-success">Finished</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <!-- Edit Button -->
                        <button type="button" class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editProgramModal{{ $program->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <!-- Delete Button -->
                        <form action="{{ route('program.destroy', $program->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this program?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editProgramModal{{ $program->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('program.update', $program->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Program</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ $program->title }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" class="form-select" required>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $program->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Due Date</label>
                                        <input type="date" name="due_date" class="form-control" value="{{ $program->due_date?->format('Y-m-d') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control">{{ $program->description }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update Program</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No programs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($programs->hasPages())
        <div class="mt-3 d-flex justify-content-end">
            {{ $programs->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addProgramModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('program.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Program</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
