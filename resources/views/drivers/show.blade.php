@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Driver Details</h5>
                    <div>
                        <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-warning">Edit Driver</a>
                        <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h6>Personal Information</h6>
                            <table class="table">
                                <tr>
                                    <th>Name:</th>
                                    <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>{{ $driver->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td>{{ $driver->address }}</td>
                                </tr>
                                <tr>
                                    <th>City:</th>
                                    <td>{{ $driver->city }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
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
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6>Vehicle Information</h6>
                            <table class="table">
                                <tr>
                                    <th>License Number:</th>
                                    <td>
                                        {{ $driver->license_number }}
                                        @if ($driver->hasExpiredLicense())
                                            <span class="badge bg-danger">Expired</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>License Expiry:</th>
                                    <td>{{ $driver->license_expiry_date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <th>Vehicle Type:</th>
                                    <td>{{ $driver->vehicle_type }}</td>
                                </tr>
                                <tr>
                                    <th>Plate Number:</th>
                                    <td>{{ $driver->vehicle_plate_number }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6 class="d-flex justify-content-between align-items-center">
                                Assigned Students
                                <a href="{{ route('drivers.assign-students', $driver) }}" class="btn btn-primary btn-sm">
                                    Assign New Students
                                </a>
                            </h6>
                            
                            @if($driver->students->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Pickup Address</th>
                                                <th>Dropoff Address</th>
                                                <th>Pickup Time</th>
                                                <th>Dropoff Time</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($driver->students as $student)
                                                <tr>
                                                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                                    <td>{{ $student->pivot->pickup_address }}</td>
                                                    <td>{{ $student->pivot->dropoff_address }}</td>
                                                    <td>{{ $student->pivot->pickup_time }}</td>
                                                    <td>{{ $student->pivot->dropoff_time }}</td>
                                                    <td>
                                                        @if($student->pivot->status === 'active')
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('drivers.remove-student', ['driver' => $driver, 'student' => $student]) }}" 
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                                onclick="return confirm('Are you sure you want to remove this student?')">
                                                                Remove
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">No students assigned to this driver.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 