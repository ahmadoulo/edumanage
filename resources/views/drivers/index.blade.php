@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Drivers</h5>
                    <a href="{{ route('drivers.create') }}" class="btn btn-primary">Add New Driver</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>License Number</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th>Students</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($drivers as $driver)
                                    <tr>
                                        <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
                                        <td>{{ $driver->phone }}</td>
                                        <td>{{ $driver->license_number }}
                                            @if ($driver->hasExpiredLicense())
                                                <span class="badge bg-danger">Expired</span>
                                            @endif
                                        </td>
                                        <td>{{ $driver->vehicle_type }} ({{ $driver->vehicle_plate_number }})</td>
                                        <td>
                                            @switch($driver->status)
                                                @case('active')
                                                    <span class="badge bg-success">Active</span>
                                                    @break
                                                @case('inactive')
                                                    <span class="badge bg-danger">Inactive</span>
                                                    @break
                                                @case('on_leave')
                                                    <span class="badge bg-warning">On Leave</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>{{ $driver->students->count() }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('drivers.show', $driver) }}" class="btn btn-info btn-sm">View</a>
                                                <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="{{ route('drivers.assign-students', $driver) }}" class="btn btn-primary btn-sm">Assign Students</a>
                                                <form action="{{ route('drivers.destroy', $driver) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this driver?')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No drivers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $drivers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 