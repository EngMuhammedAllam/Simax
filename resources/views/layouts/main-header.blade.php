<!-- start::navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{route('welcome')}}">
            <img src="{{asset('assets/images/desktop-dark.png')}}" class="img-fluid" alt="....">
        </a>
        <button class="btn off-canv d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
        <div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header d-lg-none">
                <h5 class="offcanvas-title" id="offcanvasRightLabel">QUICK LINKS</h5>
                <div class="d-flex gap-2 align-items-center">
{{--
                    <i class="fa-solid search-icon fa-magnifying-glass" data-bs-toggle="modal" data-bs-target="#search-modal"></i>
--}}
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
            </div>
            @php
                $services = \App\Models\Service::get();
            @endphp
            <div class="offcanvas-body d-lg-none">
                <div class="links">
                    <a class="nav-link active pb-3" aria-current="page" href="{{route('welcome')}}">Home</a>
                    <a class="nav-link pb-3" href="{{route('user_about')}}">About Us</a>
                    @foreach($services as $service)
                    <a class="nav-link pb-3" href="{{route('user_service_show',$service)}}">{{$service->name}}</a>
                    @endforeach
                    <a class="nav-link pb-3" href="{{route('UserGallery')}}">Gallery</a>

                    <a class="nav-link pb-3" href="{{route('user_blog')}}">Blog</a>
                    <a class="nav-link pb-3" href="{{route('user_contact_us')}}">Contact Us</a>
                </div>
                @if(request()->route()->getName() === 'welcome')
                    <button type="button" class="btn btn-primary btn-sm git-qoute w-100 mt-4">REQUEST A QOUTE</button>
                @endif
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('welcome')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('user_about')}}">About Us</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Services
                    </a>
                    <ul class="dropdown-menu">
                        @foreach($services as $service)
                         <li><a class="dropdown-item" href="{{route('user_service_show',$service)}}">{{$service->name}}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('UserGallery')}}">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('user_blog')}}">Blog</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('user_contact_us')}}">Contact Us</a>
                </li>

            </ul>
            @if(request()->route()->getName() === 'welcome')
            <div class="search d-flex align-items-center gap-4">
                <a href="#qoute">
                    <button type="button" class="btn btn-primary btn-sm git-qoute">REQUEST A QOUTE</button>
                </a>
               {{-- <i class="fa-solid fa-magnifying-glass" data-bs-toggle="modal" data-bs-target="#search-modal"></i>--}}
            </div>
            @endif
        </div>

    </div>
</nav>
<!-- end:: navbar -->
