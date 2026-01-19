@extends('Layouts.layout')
    @section('Title', 'Request to Update Employee Profile')
    @section('css')
    <link href="{{ asset('/css/admin-employees.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/login.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/employees.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stop
    @section('Content')
    <body>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        
        <div id="loadOverlay"
            style="background-color:#ffffff; position:absolute; top:0px; left:0px; width:100%; min-height:10000vh; z-index:3000;">
        </div>



        <div id="overlay"></div>
        @include('Components.sidenav', ['state' => 'Admin'])
        <div class="main">

            <div class="header">
                <p id="title">Update Employee Records</p>
                <p id="logged-user"><svg id="user"width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12.16 10.87C12.06 10.86 11.94 10.86 11.83 10.87C9.45 10.79 7.56 8.84 7.56 6.44C7.56 3.99 9.54 2 12 2C14.45 2 16.44 3.99 16.44 6.44C16.43 8.84 14.54 10.79 12.16 10.87Z"
                            stroke="#808080" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M7.15997 14.56C4.73997 16.18 4.73997 18.82 7.15997 20.43C9.90997 22.27 14.42 22.27 17.17 20.43C19.59 18.81 19.59 16.17 17.17 14.56C14.43 12.73 9.91997 12.73 7.15997 14.56Z"
                            stroke="#808080" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ $data['curr_user'] }}</p>
            </div>

            @if (session('success'))
                <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
                    <div class="toast align-items-center text-white bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif

            <div class='card-details'>
                <div class="update-form pt-5">

                    <img class="card-icon-middle" src="{{asset('assets/user.png')}}" alt="Teams logo">

                    <form method="POST" action={{ action('App\Http\Controllers\AdminController@sendEmail') }} enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        
                        
                        <div class="form-row">
                            <p class="form-label">Name</p>
                            <input class="form-input" type="text" id="mail" name="name" value="{{ Auth::user()->name }}">
                        </div>
                        
                        <div class="form-row">
                            <p class="form-label">Email</p>
                            <input class="form-input" type="email" id="mail" name="mail" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        
                        <div class="form-row">
                            <p class="form-label">Department</p>
                            <input class="form-input" type="text" id="department" name="department" value="{{ Auth::user()->department }}">
                        </div>
                        
                        <div class="form-row">
                            <p class="form-label">Position</p>
                            <input class="form-input" type="text" id="positio" name="position" value="{{ Auth::user()->position }}">
                        </div>
                        
                        <div class="form-row">
                            <p class="form-label">Extension</p>
                            <input class="form-input" type="text" id="ext" name="ext" value="{{ Auth::user()->ext }}">
                        </div>
                        
                        <div class="form-row">
                            <p class="form-label">Comment</p>
                            <textarea cols="5" class="form-input" type="text" id="comment" name="comment"></textarea>
                        </div>
                        
                        <div class="form-row" id="button-row">
                            <div class="button-group">
                                <button type="submit" class="btn-sm m-3" id="login-btn">Update</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </body>
    @stop

