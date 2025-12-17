@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- Add spacing above the card --}}
            <div class="mb-3"></div>
            
            <div class="card shadow">
                <div class="card-header position-relative bg-success py-3" style="padding-top: 1.25rem; padding-bottom: 1.25rem;">
                    <h4 class="card-title m-0 text-success">Contact Details</h4>
                    <a href="{{ route('contactform.index') }}"
                       class="btn btn-success btn-sm position-absolute"
                       style="top: 1.25rem; right: 1.5rem;">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $contactdata->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $contactdata->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $contactdata->phone }}</td>
                        </tr>
                        <tr>
                            <th>Subject</th>
                            <td>{{ $contactdata->subject }}</td>
                        </tr>
                        <tr>
                            <th>Message</th>
                            <td>{{ $contactdata->message }}</td>
                        </tr>
                        <tr>
                            <th>Submitted On</th>
                            <td>{{ optional($contactdata->created_at)->format('d M Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
