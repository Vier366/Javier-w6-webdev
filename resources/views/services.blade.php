@extends('layouts.app')
@section('content')
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
                <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                @foreach($packages as $package)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">   
                            <div class="card-header bg-dark text-white text-center py-3">
                                <h4 class="my-0 fw-normal">{{ $package['name'] }}</h4>
                            </div>
                            <div class="card-body text-center d-flex flex-column">
                                <h1 class="card-title h3">
                                    {{ $package['price'] }}
                                    <small class="text-muted fw-light">/{{ $package['hours'] }}</small>
                                </h1>
                                <ul class="list-unstyled mt-3 mb-4 text-start">
                                    @foreach($package['features'] as $feature)
                                        <li class="py-2 border-bottom text-muted">✔️ {{ $feature }}</li>
                                    @endforeach
                                </ul>
                                <button class="w-100 btn btn-lg btn-outline-dark mt-auto">
                                    Choose
                                </button>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
            
        </div>
    </main>
@endsection