@extends('layouts.app')

@section('title', 'Activities')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Activities</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Activities</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Activities</h2>
                <p class="section-lead">This is a placeholder for the user activities timeline.</p>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Recent Activities</h4>
                            </div>
                            <div class="card-body">
                                <div class="activities">
                                    <div class="activity">
                                        <div class="activity-icon bg-primary text-white shadow-primary">
                                            <i class="fas fa-comment-alt"></i>
                                        </div>
                                        <div class="activity-detail">
                                            <div class="mb-2">
                                                <span class="text-job text-primary">2 min ago</span>
                                                <span class="bullet"></span>
                                                <a class="text-job" href="#">View</a>
                                            </div>
                                            <p>Have commented on the task of <a href="#">Bagudung</a>.</p>
                                        </div>
                                    </div>
                                    <div class="activity">
                                        <div class="activity-icon bg-primary text-white shadow-primary">
                                            <i class="fas fa-unlock"></i>
                                        </div>
                                        <div class="activity-detail">
                                            <div class="mb-2">
                                                <span class="text-job text-primary">1 hour ago</span>
                                                <span class="bullet"></span>
                                                <a class="text-job" href="#">View</a>
                                            </div>
                                            <p>Login to the system.</p>
                                        </div>
                                    </div>
                                    <div class="activity">
                                        <div class="activity-icon bg-primary text-white shadow-primary">
                                            <i class="fas fa-sign-out-alt"></i>
                                        </div>
                                        <div class="activity-detail">
                                            <div class="mb-2">
                                                <span class="text-job text-primary">Yesterday</span>
                                                <span class="bullet"></span>
                                                <a class="text-job" href="#">View</a>
                                            </div>
                                            <p>Log out from the system.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
@endpush