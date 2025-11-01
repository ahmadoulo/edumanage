@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Assign Students to Driver: {{ $driver->first_name }} {{ $driver->last_name }}</div>

                <div class="card-body">
                    @if($students->count() > 0)
                        <form method="POST" action="{{ route('drivers.assign-students', $driver) }}">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="students" class="form-label">Select Students</label>
                                    <select class="form-select @error('students') is-invalid @enderror" 
                                        id="students" name="students[]" multiple required>
                                        @foreach($students as $student)
                                            <option value="{{ $student->id }}">
                                                {{ $student->first_name }} {{ $student->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('students')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple students</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="pickup_address" class="form-label">Pickup Address</label>
                                    <input type="text" class="form-control @error('pickup_address') is-invalid @enderror" 
                                        id="pickup_address" name="pickup_address" value="{{ old('pickup_address') }}" required>
                                    @error('pickup_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="dropoff_address" class="form-label">Dropoff Address</label>
                                    <input type="text" class="form-control @error('dropoff_address') is-invalid @enderror" 
                                        id="dropoff_address" name="dropoff_address" value="{{ old('dropoff_address') }}" required>
                                    @error('dropoff_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="pickup_time" class="form-label">Pickup Time</label>
                                    <input type="time" class="form-control @error('pickup_time') is-invalid @enderror" 
                                        id="pickup_time" name="pickup_time" value="{{ old('pickup_time') }}" required>
                                    @error('pickup_time')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="dropoff_time" class="form-label">Dropoff Time</label>
                                    <input type="time" class="form-control @error('dropoff_time') is-invalid @enderror" 
                                        id="dropoff_time" name="dropoff_time" value="{{ old('dropoff_time') }}" required>
                                    @error('dropoff_time')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">
                                        Assign Students
                                    </button>
                                    <a href="{{ route('drivers.show', $driver) }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info">
                            No available students to assign to this driver.
                        </div>
                        <a href="{{ route('drivers.show', $driver) }}" class="btn btn-secondary">
                            Back to Driver Details
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 