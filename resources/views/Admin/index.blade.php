@extends('Layouts.layout')
    @section('Title', 'Login')
    @section('css')
        <link href="{{ asset('/css/index.css') }}" rel="stylesheet">
        <link href="{{ asset('/css/login.css') }}" rel="stylesheet">
    @stop

    @section('Content')

    <body>
      <div id="loadOverlay" style="background-color:#ffffff; position:absolute; top:0px; left:0px; width:100%; min-height:1500vh; z-index:2000;"></div>
        <div class="container text-center">
            <div class="row align-items-start">

                <div class="row" id="logo">
                    <img id="logo-image" src="{{asset('/assets/admin-logo.png')}}" alt="Teams logo">
                </div>


                <div id="login-form">

                  <form method="POST" action={{ action('App\Http\Controllers\AdminController@login') }} enctype="multipart/form-data">
                    @csrf
                    @method('post')

                      <h4>MYDNS Internal Directory</h4>
                      <div class="form-row">
                        <p class="form-label">Email</p>
                        <input class="form-input" type="email" id="mail" name="mail">
                      </div>

                      <div class="form-row">
                        <p class="form-label">Password</p>
                        <input class="form-input" type="password" id="password" name="password">
                      </div>

                      @if (!empty($errors))
                          @if ($errors == '1')
                          <div class="form-row">
                            <p id="warning">Email or password cannot be empty!</p>
                          </div>

                          @elseif ($errors == '2')
                            <div class="form-row">
                              <p id="warning">Incorrect email or password!</p>
                            </div>
                          @endif

                      @endif

                      <div class="form-row" id="button-row">
                        <div class="button-group">
                            <button type="submit" class="btn-sm" id="login-btn">Login</button>
                        </div>
                    </div>

                  </form>

                </div>

                <div class="row" id="disclaimer-row">
                    <div class="disclaimer-group">
                    <h6 id="title">DISCLAIMER</h6>
                    <p id="disclaimer">For Official Use Only</p>
                </div>
            </div>

        </div>

    </div>
  </body>
  @stop
