@extends('Layouts.layout')
    @section('Title', 'Employee Profile U')
    @section('css')
    <link href="{{ asset('/css/unauthorizedAccess.css') }}" rel="stylesheet">
    @stop
    @section('Content')
    <body>

        <div class="main">
            <div class='card'>
                <img class="card-icon-middle" src="{{asset('assets/review.png')}}" alt="Teams logo">
                <div class='card-details-left'>
                    <h3></h3>
                    <h6>'{{$records['curr']->name}}' has requested to update their employee records as of {{$records['request']->created_at}} . Please ensure the information submitted below matches your current records:</h6>
                    
                    <div class="table-container">
                        <table>
                          <tr>
                            <th></th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Extension</th>
                            <th>Position</th>
                            <th>Department</th>
                          </tr>

                          <tr>
                            <td><strong>Current Employee Records</strong></td>
                            <td>{{$records['curr']->name}}</td>
                            <td>{{$records['curr']->email}}</td>
                            <td>{{$records['curr']->ext}}</td>
                            <td>{{$records['curr']->position}}</td>
                            <td>{{$records['curr']->department}}</td>
                          </tr>

                          <tr>
                            <td><strong>Requested Changes</strong></td>
                            <td>{{$records['request']->name}}</td>
                            <td>{{$records['request']->email}}</td>
                            <td>{{$records['request']->ext}}</td>
                            <td>{{$records['request']->position}}</td>
                            <td>{{$records['request']->department}}</td>
                          </tr>
                        </table>
                      </div>

                      <form method="POST" action="{{ action('App\Http\Controllers\AdminController@reviewResponse') }}" enctype="multipart/form-data" class="text-center mt-4">
                        @csrf
                    
                        <!-- Optional hidden input for request ID or token -->
                        <input type="hidden" name="token" value="{{ $records['request']->token ?? '' }}">
                    
                        <div class="form-row">
                            <p class="form-label">Comment</p>
                            <textarea class="form-input" type="text" id="comment" name="comment"></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3 mt-5">
                            <button type="submit" name="action" value="approve" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i> Approve
                            </button>
                    
                            <button type="submit" name="action" value="deny" class="btn btn-danger px-4">
                                <i class="bi bi-x-circle me-1"></i> Deny
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </body>
    @stop

