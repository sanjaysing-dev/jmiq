@extends('backend.layouts.companymaster')

@section('title', 'Company Dashboard')
<style>
  .info-icon {
    font-size: 13px;
  }
  thead.table-light {
    font-size: 14px;
}
</style>

@section('content')
<section class="oftions">
    <div class="container-fluid p-sm-40">
        <div class="row">
            <div class="col-lg-8">
                {{-- job applied list --}}
              <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">
                        <i class="fas fa-briefcase me-2 text-primary"></i>Latest Applications
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Applicant</th>
                                    <th>Email</th>
                                    <th>Job Title</th>
                                    <th>Resume</th>
                                    <th>Applied On</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $application)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $application->user->name }}</td>
                                        <td>{{ $application->user->email }}</td>
                                        <td>{{ optional($application->job)->title ?? 'N/A' }}</td>
                                        <td>
                                            @if($application->resume)
                                                <a href="{{ route('download.resume', $application->id) }}" class="_link text-primary fw-semibold">
                                                    Download
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $application->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($application->status == 'accepted')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif($application->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No applications found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer bg-white text-center">
                        <a href="{{ url('company/job-applications') }}" class="text-primary fw-semibold text-decoration-none">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                {{-- job applied list end --}}
                {{-- job list --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">
                        <i class="fas fa-briefcase me-2 text-primary"></i>Latest Job Posts
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Job Title</th>
                                    <th>Location</th>
                                    <th>Job Type</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Posted On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestJobs as $index => $job)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $job->title }}</td>
                                        <td>{{ $job->location ?? '—' }}</td>
                                        <td>{{ ucfirst($job->job_type) }}</td>
                                        <td>
                                            {{ $job->application_deadline ? \Carbon\Carbon::parse($job->application_deadline)->format('d M Y h:i A') : '—' }}
                                        </td>
                                        <td>
                                            @if($job->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $job->created_at->format('d M Y h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No job posts found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer bg-white text-center">
                        <a href="{{ url('company/jobs') }}" class="text-primary fw-semibold text-decoration-none">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                {{-- job list end --}}

            </div>
            <div class="col-lg-4">
                            <div class="card shadow-sm mb-4 p-20 p-sm-30 pt-sm-30">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="company-dashboard">
                                            <div class="user-details mt-4">
                                                <div class="header-top d-flex justify-content-between align-items-center">
                                                    <h3 class="section-title">Hello, {{ $user->first_name }} {{ $user->last_name }}</h3>                   
                                                </div>
                                                <h5>Company Details</h5><br>
                                                <p>
                                                    <strong>
                                                        <i class="fa-solid fa-building info-icon me-1 text-primary"></i>
                                                        Company Name:
                                                    </strong> 
                                                    {{ $company->company_name }}
                                                    </p>

                                                    <p>
                                                    <strong>
                                                        <i class="fa-solid fa-layer-group info-icon text-primary"></i>
                                                        Industry:
                                                    </strong> 
                                                    {{ $company->industry }}
                                                    </p>

                                                    <p>
                                                    <strong>
                                                        <i class="fa-solid fa-user-group info-icon text-primary"></i>
                                                        Number of Employees:
                                                    </strong> 
                                                    {{ $company->number_of_employees }}
                                                    </p>

                                                    <p>
                                                    <strong>
                                                        <i class="fa-solid fa-id-badge me-1 info-icon text-primary"></i>
                                                        Your Designation:
                                                    </strong> 
                                                    {{ $company->designation }}
                                                    </p>

                                            </div><br>
                                            <div class="edit-profile">                                              
                                                <a href="{{ route('company.edit-profile') }}" class="edit-profile ms-auto align-self-start text-primary fs-bold">
                                                    Edit
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                 
            </div>

        </div>
    </div>
</section>
@endsection
